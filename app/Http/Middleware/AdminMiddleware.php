<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            // Redirect to public map with login modal trigger
            return redirect()->route('public.map')
                ->with('show_login_modal', true)
                ->with('error', 'Silakan login sebagai admin untuk mengakses halaman ini.');
        }

        // Check if user has admin role
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('public.map')
                ->with('error', 'Anda tidak memiliki akses ke halaman admin.');
        }

        return $next($request);
    }
}
