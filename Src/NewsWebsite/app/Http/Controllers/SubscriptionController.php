<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function toggleAuthor(Request $request, User $author): RedirectResponse
    {
        return $this->toggleFollow(
            $request,
            User::class,
            $author->id,
            'tác giả '.$author->name
        );
    }

    public function toggleCategory(Request $request, Category $category): RedirectResponse
    {
        return $this->toggleFollow(
            $request,
            Category::class,
            $category->id,
            'chuyên mục '.$category->name
        );
    }

    public function unsubscribe(string $token): RedirectResponse
    {
        $sub = Subscription::where('unsubscribe_token', $token)->first();
        if (! $sub) {
            return redirect()->route('home')->with('error', 'Liên kết hủy theo dõi không hợp lệ hoặc đã hết hạn.');
        }

        $sub->update(['is_active' => false]);

        return redirect()->route('home')->with('success', 'Đã hủy nhận thông báo email cho đăng ký theo dõi này.');
    }

    private function toggleFollow(Request $request, string $followableType, int $followableId, string $label): RedirectResponse
    {
        $user = $request->user();
        $email = $user ? $user->email : trim((string) $request->input('email', ''));

        if ($email === '') {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập (hoặc nhập Email) để theo dõi '.$label.'.');
        }

        if (! $user) {
            $validated = $request->validate([
                'email' => ['required', 'email', 'max:150'],
            ]);
            $email = $validated['email'];
        }

        $email = mb_strtolower($email);
        $existing = Subscription::where('email', $email)
            ->where('followable_type', $followableType)
            ->where('followable_id', $followableId)
            ->first();

        if ($existing && $existing->is_active) {
            $existing->update(['is_active' => false]);

            return back()->with('success', 'Đã hủy theo dõi '.$label.'.');
        }

        Subscription::updateOrCreate(
            [
                'email' => $email,
                'followable_type' => $followableType,
                'followable_id' => $followableId,
            ],
            [
                'user_id' => $user?->id,
                'unsubscribe_token' => $existing?->unsubscribe_token ?: Str::random(48),
                'is_active' => true,
            ]
        );

        return back()->with('success', 'Đã bật theo dõi '.$label.'! Khi có bài mới được duyệt, hệ thống sẽ gửi thông báo về '.$email.'.');
    }
}
