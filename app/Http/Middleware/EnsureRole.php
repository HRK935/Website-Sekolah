<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Kernel;

class EnsureRole
{
	/**
	 * Handle an incoming request by ensuring the authenticated user has one of the allowed roles.
	 * Roles can be provided as numeric IDs or as role names. Accepts comma-separated lists too.
	 */
	public function handle(Request $request, Closure $next, ...$roles)
	{
		$user = $request->user() ?? Auth::user();

		if (! $user) {
			return redirect()->route('login');
		}

		// Flatten arguments: support ->middleware('role:admin,staff') or ->middleware('role:1')
		$flattened = [];
		foreach ($roles as $r) {
			foreach (array_map('trim', explode(',', (string) $r)) as $p) {
				if ($p !== '') {
					$flattened[] = $p;
				}
			}
		}

		$map = Kernel::getRoleMap(); // id => name
		$lowerMap = array_map('strtolower', $map);

		$allowedNames = [];
		$allowedIds = [];

		foreach ($flattened as $r) {
			if (ctype_digit((string)$r)) {
				$id = (int) $r;
				$allowedIds[] = $id;
				if (isset($map[$id])) {
					$allowedNames[] = strtolower($map[$id]);
				}
			} else {
				$r = strtolower($r);
				$allowedNames[] = $r;
				$id = array_search($r, $lowerMap, true);
				if ($id !== false) {
					$allowedIds[] = (int) $id;
				}
			}
		}

		// If user has role_id and it matches
		if (isset($user->role_id) && in_array((int)$user->role_id, $allowedIds, true)) {
			return $next($request);
		}

		// If relation exists, check by name
		$rname = strtolower(optional($user->role)->name ?: '');
		if ($rname && in_array($rname, $allowedNames, true)) {
			return $next($request);
		}

		// If model uses spatie/permission, allow its helper
		if (method_exists($user, 'hasAnyRole')) {
			if ($user->hasAnyRole($allowedNames)) {
				return $next($request);
			}
		}

		abort(403, 'Unauthorized (role)');
	}
}
