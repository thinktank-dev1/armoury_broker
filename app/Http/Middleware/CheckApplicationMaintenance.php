<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckApplicationMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        $maintenance = DB::table('app_settings')
            ->where('key', 'maintenance_mode')
            ->value('value');

        if ($maintenance !== '1') {
            return $next($request);
        }

        // Allow administrators to access the application.
        if (auth()->check() && auth()->user()->role->name == "admin") {
            return $next($request);
        }

        // Allow login/logout routes if needed.
        if ($request->routeIs('login', 'logout')) {
            return $next($request);
        }

        return response()->view('errors.maintenance', [], 503);
    }
}
