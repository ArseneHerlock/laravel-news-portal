<?php

namespace App\Http\Controllers;

use App\Models\AuthorProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showUserLogin(): View
    {
        return view('auth.portal-login', [
            'portalRole' => 'user',
            'portalTitle' => 'Đăng nhập Độc giả',
        ]);
    }

    public function showAuthorLogin(): View
    {
        return view('auth.portal-login', [
            'portalRole' => 'author',
            'portalTitle' => 'Đăng nhập Tác giả',
        ]);
    }

    public function showAdminLogin(): View
    {
        return view('auth.portal-login', [
            'portalRole' => 'admin',
            'portalTitle' => 'Đăng nhập Quản trị',
        ]);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status === 'banned') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Tài khoản của bạn đã bị khóa bởi quản trị viên.',
                ])->onlyInput('email');
            }

            return redirect()->intended($user->dashboardRoute())
                ->with('success', 'Chào mừng trở lại, '.$user->name.'!');
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->onlyInput('email');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['nullable', 'string', 'max:100', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'register_as_author' => ['nullable', 'boolean'],
        ]);

        $username = $validated['username'] ?? null;
        if (! $username) {
            $base = Str::slug($validated['name']) ?: 'reader';
            $username = $base;
            $counter = 1;
            while (User::where('username', $username)->exists()) {
                $username = $base.'-'.$counter++;
            }
        }

        $wantsAuthor = $request->boolean('register_as_author');

        $user = User::create([
            'role_id' => 3,
            'name' => $validated['name'],
            'username' => $username,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'avatar' => $wantsAuthor ? 'assets/img/avatar-author.svg' : 'assets/img/avatar-user.svg',
            'bio' => $wantsAuthor ? 'Cộng tác viên tại Zaira News Portal.' : 'Độc giả tại Zaira News Portal.',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        if ($wantsAuthor) {
            AuthorProfile::create([
                'user_id' => $user->id,
                'designation' => 'Cộng tác viên',
                'about' => $user->bio,
                'is_approved' => false,
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect($user->dashboardRoute())
            ->with('success', 'Tạo tài khoản thành công! Chào mừng bạn đến với Zaira.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Bạn đã đăng xuất.');
    }

    public function demoSwitch(Request $request, string $role): RedirectResponse
    {
        abort_unless(app()->environment('local', 'testing'), 404);

        $email = match ($role) {
            'admin' => 'admin@gmail.com',
            'author' => 'author@gmail.com',
            default => 'user@gmail.com',
        };

        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('login')->with('error', 'Không tìm thấy tài khoản demo. Vui lòng chạy Seeder.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardRoute())
            ->with('success', 'Đã chuyển sang tài khoản demo: '.$user->name.' ('.strtoupper($role).')');
    }
}