<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Get user after authentication
        $user = Auth::user();

        // Check if user is active
        if (!$user->is_active) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akun Anda tidak aktif. Silakan hubungi administrator.',
            ]);
        }

        $message = $user->isAdmin()
            ? 'Selamat datang di Admin Dashboard, ' . $user->name . '!'
            : 'Login berhasil, ' . $user->name . '!';

        // REDIRECT LANGSUNG KE DASHBOARD - BUKAN KE /admin
        if ($user->isAdmin()) {
            return redirect('/admin/dashboard')->with('success', $message);
        }

        return redirect('/map')->with('success', $message);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $userName = Auth::user()->name ?? '';

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('public.map')
            ->with('success', 'Logout berhasil. Sampai jumpa' . ($userName ? ', ' . $userName : '') . '!');
    }
}
