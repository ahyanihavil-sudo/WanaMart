<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // If guest, send to login
        if (!$user) {
            return redirect()->guest(route('login'));
        }

        // Support multiple roles: e.g., role:admin,salesadm
        $allowed = array_map('trim', explode(',', $role));
        if (!in_array($user->role, $allowed, true)) {
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            if ($user->role === 'kasir') {
                return redirect()->route('kasir.dashboard');
            }
            if ($user->role === 'salesadm') {
                return redirect()->route('salesadm.produk.index');
            }
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
