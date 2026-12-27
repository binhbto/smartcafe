<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->user() && $request->user()->status === 'active') {
            foreach (['admin', 'cashier', 'barista'] as $role) {
                if ($request->user()->hasRole($role)) {
                    return redirect()->route($role.'.dashboard');
                }
            }
        }
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);
        $key = 'login:'.hash('sha256', Str::lower($credentials['email']).'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => 'Thử lại sau '.RateLimiter::availableIn($key).' giây.']);
        }
        try {
            $authenticated = Auth::attempt($credentials + ['status' => 'active'], $request->boolean('remember'));
        } catch (\RuntimeException $exception) {
            if (!str_contains($exception->getMessage(), 'password does not use')) {
                throw $exception;
            }
            $authenticated = false;
        }
        if (!$authenticated) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['email' => 'Thông tin đăng nhập không hợp lệ.']);
        }
        $user = $request->user();
        foreach (['admin', 'cashier', 'barista'] as $role) {
            if ($user->hasRole($role)) {
                RateLimiter::clear($key);
                $request->session()->regenerate();
                return redirect()->route($role.'.dashboard');
            }
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        RateLimiter::hit($key, 60);
        throw ValidationException::withMessages(['email' => 'Tài khoản không có quyền truy cập.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
