<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MdAdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('mdadmin_logged_in')) {
            return redirect()->route('mdadmin.login');
        }

        return $next($request);
    }
}
