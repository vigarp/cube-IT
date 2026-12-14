<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    private const ROUTE_DASHBOARD = 'admin.dashboard';

    private const ROUTE_LOGIN = 'admin.login';

    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(self::ROUTE_DASHBOARD);
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(
            [
                'username' => ['required', 'string', 'max:60'],
                'password' => ['required', 'string'],
            ],
            [
                'username.required' => 'Username wajib diisi.',
                'password.required' => 'Password wajib diisi.',
            ],
        );

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route(self::ROUTE_DASHBOARD));
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Username atau password yang Anda masukkan salah.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(self::ROUTE_LOGIN)->with('success', 'Anda berhasil keluar dari panel admin.');
    }
}
