<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $admin = $request->session()->get('admin');

        // Check whether user is logged in
        if (!$admin || empty($admin->id) || empty($admin->role_id)) {
            $request->session()->forget(['admin', 'permissions']);

            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        // Check whether user's role is allowed
        $allowedRoles = array_map('strval', $roles);
        $userRole = (string) $admin->role_id;

        if (!in_array($userRole, $allowedRoles, true)) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}