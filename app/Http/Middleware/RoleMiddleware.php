<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Sekat akses jika akaun telah dinyahaktifkan oleh pentadbir
        if ($user->status === 'disabled') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => __('ui.account_disabled')]);
        }

        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            abort(403, __('ui.unauthorized_access'));
        }

        return $next($request);
    }
}
