<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission): Response
    {
        $admin = $request->session()->get('admin');

        // Check authentication
        if (!$admin || empty($admin->id) || empty($admin->role_id)) {
            $request->session()->forget(['admin', 'permissions']);

            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        // Check permission
        $permissions = $request->session()->get('permissions', []);

        if (!in_array($permission, $permissions, true)) {
            abort(403, 'You do not have permission to perform this action.');
        }

        return $next($request);
    }
}