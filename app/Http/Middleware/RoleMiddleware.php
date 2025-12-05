<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
	/**
	 * Handle an incoming request.
	 * Redirect ke login jika belum autentikasi, lalu delegasikan pengecekan role.
	 */
	public function handle(Request $request, Closure $next, ...$roles)
	{
		$user = Auth::user();

		if (! $user) {
			// belum login -> arahkan ke halaman login
			return redirect()->route('login');
		}

		// Delegasikan logic pengecekan role ke EnsureRole (lebih lengkap)
		$ensure = new EnsureRole();
		return $ensure->handle($request, $next, ...$roles);
	}
}
