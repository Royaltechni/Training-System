<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, $permission)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->hasPermission($permission)) {
            return $next($request);
        }

        abort(403, 'هذه الصلاحية معطلة حالياً من قبل مدير النظام.');
    }
}
