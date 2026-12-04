<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HrorbitAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->session()->get('admin');

        if (!$admin ||  empty($admin->id) ||  empty($admin->role_id) ) {
            $request->session()->forget(['admin', 'permissions']);

            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        return $next($request);
    }
}