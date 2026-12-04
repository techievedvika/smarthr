<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\PermissionService;
use Symfony\Component\HttpFoundation\Response;

class HrorbitAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->session()->get('admin');

        $user = !empty($admin->id)
            ? DB::table('users')->where('id', $admin->id)->first()
            : null;

        $service = app(PermissionService::class);
        $role = $user ? $service->accountRole($user) : null;

        if (!$user || !$role) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Your session has expired or your account is inactive.'
                ], 401);
            }

            return redirect()->route('login')
                ->with('error', 'Please log in to continue.');
        }

        $admin->name = $user->name;
        $admin->email = $user->email;
        $admin->company_id = $user->company_id;
        $admin->role_id = $role->id;
        $admin->role_name = $role->role_name;
        $admin->status_id = $user->status_id;
        $admin->is_platform = (bool) $role->is_platform;
        $admin->is_company_owner = (bool) $role->is_company_owner;

        $admin->employee_id = $user->company_id !== null
            ? DB::table('employees')
                ->where('company_id', $user->company_id)
                ->where('user_id', $user->id)
                ->where('status_id', 1)->value('id')
            : null;

        $request->session()->put([
            'admin' => $admin,
            'permissions' => $service->permissions($user->company_id, $role),
        ]);

        return $next($request);
    }
}