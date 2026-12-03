<?php

namespace App\Http\Controllers;

use App\Enums\PostStatus;
use App\Models\AuthorProfile;
use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthorWorkspaceController extends Controller
{
    public function comments(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->input('status', 'all');
        $search = trim((string) $request->input('search', ''));

        $query = Comment::with(['post:id,title,slug,user_id', 'user:id,name,email,avatar'])
            ->whereHas('post', fn ($q) => $q->where('user_id', $user->id));

        if (in_array($statusFilter, ['approved', 'pending', 'rejected'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('post', fn ($pq) => $pq->where('title', 'like', "%{$search}%"));
            });
        }

        $comments = $query->latest()->paginate((int) config('huit.limits.portal_posts_per_page', 10))->withQueryString();

        return view('portal.author.comments', compact('comments', 'statusFilter', 'search'));
    }

    public function showComment(Request $request, Comment $comment): View
    {
        $this->authorizeComment($request, $comment);
        $comment->load(['post:id,title,slug,user_id', 'user:id,name,email,avatar', 'replies.user:id,name,avatar']);

        return view('portal.author.comment-show', compact('comment'));
    }

    public function moderateComment(Request $request, Comment $comment): RedirectResponse
    {
        $this->authorizeComment($request, $comment);

        $validated = $request->validate([
            'status' => ['required', 'in:approved,pending,rejected'],
        ]);

        $comment->update(['status' => $validated['status']]);

        return back()->with('success', 'Đã cập nhật trạng thái bình luận.');
    }

    public function replyComment(Request $request, Comment $comment): RedirectResponse
    {
        $this->authorizeComment($request, $comment);

        $validated = $request->validate([
            'comment' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        Comment::create([
            'post_id' => $comment->post_id,
            'user_id' => $request->user()->id,
            'parent_id' => $comment->parent_id ?: $comment->id,
            'comment' => $validated['comment'],
            'status' => 'approved',
        ]);

        if ($comment->status !== 'approved') {
            $comment->update(['status' => 'approved']);
        }

        return back()->with('success', 'Đã gửi phản hồi tới bình luận của độc giả.');
    }

    public function destroyComment(Request $request, Comment $comment): RedirectResponse
    {
        $this->authorizeComment($request, $comment);
        $comment->delete();

        return redirect()->route('author.comments')->with('success', 'Đã xóa bình luận.');
    }

    public function savedPosts(Request $request): View
    {
        $bookmarks = Bookmark::with(['post.category', 'post.author'])
            ->where('user_id', $request->user()->id)
            ->whereHas('post', fn ($q) => $q->where('status', PostStatus::PUBLISHED->value))
            ->latest()
            ->paginate(8);

        return view('portal.author.saved', compact('bookmarks'));
    }

    public function editProfile(Request $request): View
    {
        $user = $request->user()->load('authorProfile');

        return view('portal.author.profile', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:25'],
            'bio' => ['nullable', 'string', 'max:1500'],
            'designation' => ['required', 'string', 'max:100'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'twitter' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $userPayload = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar && str_starts_with($user->avatar, 'storage/uploads/')) {
                Storage::disk('public')->delete(Str::after($user->avatar, 'storage/'));
            }
            $storedPath = $request->file('avatar')->store('uploads/avatars', 'public');
            $userPayload['avatar'] = 'storage/'.$storedPath;
        }

        $user->update($userPayload);

        AuthorProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'designation' => $validated['designation'],
                'about' => $validated['bio'] ?? $user->authorProfile?->about,
                'facebook' => $validated['facebook'] ?? null,
                'twitter' => $validated['twitter'] ?? null,
                'linkedin' => $validated['linkedin'] ?? null,
                'instagram' => $validated['instagram'] ?? null,
                'is_approved' => $user->authorProfile?->is_approved ?? true,
            ]
        );

        return back()->with('success', 'Đã cập nhật Hồ sơ Tác giả và liên kết mạng xã hội.');
    }

    public function editPassword(): View
    {
        return view('portal.author.change-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Đã đổi mật khẩu tài khoản thành công.');
    }

    public function tickets(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->input('status', 'all');
        $search = trim((string) $request->input('search', ''));

        $query = Ticket::withCount('replies')->where('user_id', $user->id);

        if (in_array($statusFilter, ['open', 'in_progress', 'closed'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                    ->orWhere('ticket_code', 'like', "%{$search}%");
            });
        }

        $tickets = $query->latest()->paginate(10)->withQueryString();

        return view('portal.author.tickets', compact('tickets', 'statusFilter', 'search'));
    }

    public function createTicket(): View
    {
        return view('portal.author.ticket-create');
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'in:low,medium,high'],
            'message' => ['required', 'string', 'max:3000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = 'storage/'.$request->file('attachment')->store('uploads/tickets', 'public');
        }

        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'ticket_code' => 'TCK-'.strtoupper(Str::random(6)),
            'subject' => $validated['subject'],
            'priority' => $validated['priority'],
            'status' => 'open',
        ]);

        $ticket->replies()->create([
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
            'file_attachment' => $attachmentPath,
        ]);

        return redirect()->route('author.tickets.show', $ticket)
            ->with('success', 'Đã tạo phiếu hỗ trợ '.$ticket->ticket_code.' thành công.');
    }

    public function showTicket(Request $request, Ticket $ticket): View
    {
        $this->authorizeTicket($request, $ticket);
        $ticket->load(['user:id,name,avatar', 'replies.user:id,name,avatar']);

        return view('portal.author.ticket-show', compact('ticket'));
    }

    public function replyTicket(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorizeTicket($request, $ticket);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:3000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = 'storage/'.$request->file('attachment')->store('uploads/tickets', 'public');
        }

        $ticket->replies()->create([
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
            'file_attachment' => $attachmentPath,
        ]);

        if ($ticket->status === 'closed') {
            $ticket->update(['status' => 'open']);
        }

        return back()->with('success', 'Đã gửi phản hồi trong phiếu hỗ trợ.');
    }

    public function closeTicket(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorizeTicket($request, $ticket);
        $ticket->update(['status' => 'closed']);

        return back()->with('success', 'Đã đánh dấu hoàn tất và đóng phiếu hỗ trợ.');
    }

    public function destroyTicket(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorizeTicket($request, $ticket);

        foreach ($ticket->replies as $reply) {
            if ($reply->file_attachment && str_starts_with($reply->file_attachment, 'storage/uploads/')) {
                Storage::disk('public')->delete(Str::after($reply->file_attachment, 'storage/'));
            }
        }

        $ticket->delete();

        return redirect()->route('author.tickets')->with('success', 'Đã xóa phiếu hỗ trợ.');
    }

    private function authorizeComment(Request $request, Comment $comment): void
    {
        $user = $request->user();
        abort_unless($comment->post && ($comment->post->user_id === $user->id || $user->isAdmin()), 403);
    }

    private function authorizeTicket(Request $request, Ticket $ticket): void
    {
        $user = $request->user();
        abort_unless($ticket->user_id === $user->id || $user->isAdmin(), 403);
    }
}
