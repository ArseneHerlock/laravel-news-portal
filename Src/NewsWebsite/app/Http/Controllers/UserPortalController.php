<?php

namespace App\Http\Controllers;

use App\Models\AuthorProfile;
use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $bookmarks = Bookmark::with(['post.category', 'post.author'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $comments = Comment::with('post')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $tickets = Ticket::where('user_id', $user->id)->latest()->get();

        $stats = [
            'bookmarks_count' => $bookmarks->count(),
            'comments_count' => $comments->count(),
            'approved_comments' => $comments->where('status', 'approved')->count(),
            'tickets_count' => $tickets->count(),
        ];

        return view('portal.user.dashboard', compact('user', 'bookmarks', 'comments', 'tickets', 'stats'));
    }

    public function settings(Request $request): View
    {
        return view('portal.user.settings', ['user' => $request->user()]);
    }

    public function applyAuthor(Request $request): View
    {
        return view('portal.user.apply-author', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Thông tin cá nhân đã được cập nhật.');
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

        return back()->with('success', 'Mật khẩu đã được thay đổi thành công.');
    }

    public function requestAuthorRole(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'designation' => ['required', 'string', 'max:100'],
            'about' => ['required', 'string', 'max:1000'],
        ]);

        AuthorProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'designation' => $validated['designation'],
                'about' => $validated['about'],
                'is_approved' => false,
            ]
        );

        return back()->with('success', 'Yêu cầu trở thành Tác giả đã được gửi. Vui lòng chờ Quản trị viên phê duyệt!');
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'in:low,medium,high'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $validated) {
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
            ]);
        });

        return back()->with('success', 'Yêu cầu hỗ trợ đã được tạo thành công.');
    }

    public function replyToTicket(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_unless($ticket->user_id === $request->user()->id, 404);

        $validated = $request->validate(['message' => ['required', 'string', 'max:2000']]);

        if ($ticket->status === 'closed') {
            return back()->with('error', 'Ticket đã đóng. Vui lòng tạo yêu cầu mới nếu cần hỗ trợ thêm.');
        }

        $ticket->replies()->create([
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Phản hồi đã được gửi.');
    }
}
