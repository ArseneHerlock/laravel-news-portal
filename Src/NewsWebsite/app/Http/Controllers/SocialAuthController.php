<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\SocialAccount;
use App\Models\User;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SocialAuthController extends Controller
{
    /**
     * Supported OAuth providers (extensible without altering users table).
     *
     * @var list<string>
     */
    private const ALLOWED_PROVIDERS = ['google', 'facebook'];

    public function redirect(string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);

        if (! config("services.{$provider}.client_id") || ! config("services.{$provider}.client_secret")) {
            return redirect()->route('login')->with(
                'error',
                'Đăng nhập bằng '.ucfirst($provider).' chưa được cấu hình khóa OAuth trong .env.'
            );
        }

        return Socialite::driver($provider)
            ->redirectUrl(url("/auth/{$provider}/callback"))
            ->redirect();
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);

        try {
            $oauthUser = Socialite::driver($provider)
                ->redirectUrl(url("/auth/{$provider}/callback"))
                ->user();
        } catch (Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Không thể xác thực tài khoản '.ucfirst($provider).'. Vui lòng thử lại.',
            ]);
        }

        $email = trim((string) $oauthUser->getEmail());
        if ($email === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Tài khoản '.ucfirst($provider).' không cung cấp địa chỉ Email hợp lệ.',
            ]);
        }

        $user = DB::transaction(function () use ($provider, $oauthUser, $email): User {
            $social = SocialAccount::where('provider', $provider)
                ->where('provider_id', (string) $oauthUser->getId())
                ->first();

            if ($social && $social->user) {
                $social->update([
                    'provider_email' => $email,
                    'provider_avatar' => $oauthUser->getAvatar(),
                    'token' => $oauthUser->token ?? null,
                    'refresh_token' => $oauthUser->refreshToken ?? null,
                ]);

                return $social->user;
            }

            $user = User::where('email', $email)->first();

            if (! $user) {
                $userRoleId = Role::idFor(UserRole::USER);
                abort_if(! $userRoleId, 500, 'Thiếu cấu hình vai trò người dùng.');

                $displayName = trim((string) ($oauthUser->getName() ?: $oauthUser->getNickname() ?: 'Độc giả Huit'));
                $user = User::create([
                    'role_id' => $userRoleId,
                    'name' => $displayName,
                    'username' => SlugGenerator::unique(User::class, $displayName, null, 'reader', 'username', 1),
                    'email' => $email,
                    'password' => null,
                    'avatar' => $oauthUser->getAvatar() ?: config('huit.defaults.avatar_user', 'assets/img/avatar-user.jpg'),
                    'bio' => 'Thành viên đăng nhập qua '.ucfirst($provider).'.',
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]);
            } elseif (! $user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            SocialAccount::updateOrCreate(
                ['provider' => $provider, 'provider_id' => (string) $oauthUser->getId()],
                [
                    'user_id' => $user->id,
                    'provider_email' => $email,
                    'provider_avatar' => $oauthUser->getAvatar(),
                    'token' => $oauthUser->token ?? null,
                    'refresh_token' => $oauthUser->refreshToken ?? null,
                ]
            );

            return $user;
        });

        if ($user->status === 'banned') {
            return redirect()->route('login')->withErrors([
                'email' => 'Tài khoản của bạn đã bị quản trị viên tạm khóa.',
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended($user->dashboardRoute())
            ->with('success', 'Đăng nhập bằng '.ucfirst($provider).' thành công. Chào mừng '.$user->name.'!');
    }
}
