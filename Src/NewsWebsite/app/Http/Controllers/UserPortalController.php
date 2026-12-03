<?php

namespace App\Http\Controllers;

use App\Models\AuthorProfile;
use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Subscription;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
        $subscriptions = Subscription::with('followable')
            ->where('is_active', true)
            ->where(fn ($q) => $q->where('user_id', $user->id)->orWhere('email', mb_strtolower($user->email)))
            ->latest()
            ->get();

        $stats = [
            'bookmarks_count' => $bookmarks->count(),
            'comments_count' => $comments->count(),
            'approved_comments' => $comments->where('status', 'approved')->count(),
            'tickets_count' => $tickets->count(),
        ];

        return view('portal.user.dashboard', compact('user', 'bookmarks', 'comments', 'tickets', 'subscriptions', 'stats'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar && str_starts_with($user->avatar, 'storage/uploads/')) {
                Storage::disk('public')->delete(Str::after($user->avatar, 'storage/'));
            }
            $storedPath = $request->file('avatar')->store('uploads/avatars', 'public');
            $payload['avatar'] = 'storage/'.$storedPath;
        }

        $user->update($payload);

        return back()->with('success', 'Đã cập nhật thông tin hồ sơ của bạn.');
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

        return back()->with('success', 'Đổi mật khẩu thành công.');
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

        return back()->with('success', 'Đã gửi đơn đăng ký trở thành Tác giả để Quản trị viên phê duyệt!');
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'in:low,medium,high'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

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

        return back()->with('success', 'Đã tạo phiếu hỗ trợ '.$ticket->ticket_code.' thành công.');
    }
}
