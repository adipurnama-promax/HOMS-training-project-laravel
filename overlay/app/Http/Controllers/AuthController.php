<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\LoginLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        $request->session()->regenerate();
        $user = $request->user();
        if (!$user->is_active || !$user->role?->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return back()->withErrors(['email' => 'Akun tidak aktif. Hubungi administrator.'])->onlyInput('email');
        }

        LoginLog::create(['user_id' => $user->id, 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'login_at' => now()]);
        ActivityLog::create(['user_id' => $user->id, 'module' => 'auth', 'action' => 'login', 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]);

        return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang, '.$user->name.'.');
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            LoginLog::where('user_id', $user->id)->whereNull('logout_at')->latest('login_at')->first()?->update(['logout_at' => now()]);
            ActivityLog::create(['user_id' => $user->id, 'module' => 'auth', 'action' => 'logout', 'ip_address' => $request->ip(), 'user_agent' => substr((string) $request->userAgent(), 0, 1000), 'created_at' => now()]);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }
}
