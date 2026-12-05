<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request and verify user role & account status.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để truy cập khu vực này.');
        }

        if ($user->status === 'banned') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Tài khoản của bạn đã bị quản trị viên tạm khóa.',
            ]);
        }

        $userRole = $user->roleName();

        // Admin has universal access or check if user's role is in allowed roles
        if ($user->isAdmin() || in_array($userRole, $roles, true)) {
            return $next($request);
        }

        return redirect($user->dashboardRoute())
            ->with('error', 'Bạn không có quyền truy cập vào khu vực đó.');
    }
}
