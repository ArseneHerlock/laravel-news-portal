<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AuthorProfile;
use App\Models\Role;
use App\Models\User;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showUserLogin(): View
    {
        return view('auth.user-login');
    }

    public function showAuthorLogin(): View
    {
        $isDemo = self::isDemoEnabled();

        return view('auth.portal-login', [
            'portalRole' => UserRole::AUTHOR->value,
            'portalTitle' => 'Đăng nhập Góc Tác giả',
            'demoEmail' => $isDemo ? config('huit.demo.accounts.author') : '',
            'demoPassword' => $isDemo ? config('huit.demo.password') : '',
        ]);
    }

    public function showAdminLogin(): View
    {
        $isDemo = self::isDemoEnabled();

        return view('auth.portal-login', [
            'portalRole' => UserRole::ADMIN->value,
            'portalTitle' => 'Đăng nhập Trang Quản trị',
            'demoEmail' => $isDemo ? config('huit.demo.accounts.admin') : '',
            'demoPassword' => $isDemo ? config('huit.demo.password') : '',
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
            /** @var User $user */
            $user = Auth::user();

            if ($user->status === 'banned') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Tài khoản của bạn đã bị quản trị viên tạm khóa.',
                ])->onlyInput('email');
            }

            return redirect()->intended($user->dashboardRoute())
                ->with('success', 'Chào mừng trở lại, '.$user->name.'!');
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không chính xác.',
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

        $username = $validated['username']
            ?? SlugGenerator::unique(User::class, $validated['name'], null, 'reader', 'username', 1);

        $wantsAuthor = $request->boolean('register_as_author');

        $userRoleId = Role::idFor(UserRole::USER);
        abort_if(! $userRoleId, 500, 'Thiếu cấu hình vai trò người dùng.');

        $user = User::create([
            'role_id' => $userRoleId,
            'name' => $validated['name'],
            'username' => $username,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'avatar' => config('huit.defaults.avatar_user', 'assets/img/avatar-user.jpg'),
            'bio' => 'Độc giả tại cổng thông tin.',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        if ($wantsAuthor) {
            AuthorProfile::create([
                'user_id' => $user->id,
                'designation' => 'Tác giả cộng tác',
                'about' => 'Đăng ký quyền tác giả khi tạo tài khoản.',
                'is_approved' => false,
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $message = $wantsAuthor
            ? 'Tạo tài khoản thành công! Yêu cầu cấp quyền Tác giả đã được gửi tới Quản trị viên phê duyệt.'
            : 'Tạo tài khoản thành công! Chào mừng bạn đến với Huit.';

        return redirect($user->dashboardRoute())->with('success', $message);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Bạn đã đăng xuất.');
    }

    /**
     * Quick 1-click Demo Role Switcher (only enabled in local/testing/debug environments).
     */
    public function demoSwitch(Request $request, string $role): RedirectResponse
    {
        abort_unless(self::isDemoEnabled(), 404);

        $email = match ($role) {
            UserRole::ADMIN->value => config('huit.demo.accounts.admin'),
            UserRole::AUTHOR->value => config('huit.demo.accounts.author'),
            default => config('huit.demo.accounts.user'),
        };

        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('login')->with('error', 'Không tìm thấy tài khoản mẫu. Vui lòng chạy seeder.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardRoute())
            ->with('success', 'Đã chuyển sang tài khoản: '.$user->name.' ('.strtoupper($role).')');
    }

    public function redirectToDashboard(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        return redirect($user->dashboardRoute());
    }

    public static function isDemoEnabled(): bool
    {
        $override = config('huit.demo.enabled');
        if ($override !== null && $override !== '' && ! filter_var($override, FILTER_VALIDATE_BOOLEAN)) {
            return false;
        }

        return app()->environment(['local', 'testing']) || (bool) config('app.debug');
    }
}
