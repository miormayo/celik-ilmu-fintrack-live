<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('ui.invalid_credentials')]);
        }

        $user = Auth::user();

        if ($user->status === 'disabled') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('ui.account_disabled')]);
        }

        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);

        ActivityLog::record(
            'login',
            'auth',
            "Pengguna {$user->name} ({$user->role}) log masuk ke sistem.",
            $user->id,
            $user->id
        );

        return redirect()->intended(route('dashboard'))
            ->with('success', __('ui.welcome_back', ['name' => $user->name]));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? null,
            'role' => 'parent',
            'status' => 'active',
            'password' => Hash::make($data['password']),
            'last_login_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLog::record(
            'register',
            'auth',
            "Pendaftaran akaun penjaga baharu: {$user->name} ({$user->email}).",
            $user->id,
            $user->id
        );

        return redirect()->route('dashboard')
            ->with('success', __('ui.register_success'));
    }

    public function profile(Request $request): View
    {
        $user = $request->user()->load(['students.program']);

        $qrPayload = implode("\n", [
            'CELIK ILMU FINTRACK - PROFIL PENGGUNA',
            'Nama: ' . $user->name,
            'E-mel: ' . $user->email,
            'Peranan: ' . strtoupper($user->role),
            'Status: ' . strtoupper($user->status),
        ]);

        $qrCode = QrCodeService::generate($qrPayload);
        $recentActivities = $user->activityLogs()->latest()->limit(8)->get();

        return view('auth.profile', compact('user', 'qrCode', 'recentActivities'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::record(
            'update',
            'auth',
            "Pengguna {$user->name} mengemas kini kata laluan akaun.",
            $user->id
        );

        return back()->with('success', __('ui.password_updated'));
    }

    public function switchLocale(string $locale): RedirectResponse
    {
        if (in_array($locale, ['ms', 'en'], true)) {
            session(['locale' => $locale]);
        }

        return back();
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            ActivityLog::record(
                'logout',
                'auth',
                "Pengguna {$user->name} log keluar daripada sistem.",
                $user->id,
                $user->id
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', __('ui.logout_success'));
    }
}
