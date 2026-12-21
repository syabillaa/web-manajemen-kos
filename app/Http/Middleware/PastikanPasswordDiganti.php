<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanPasswordDiganti
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password && ! $request->routeIs('aktivasi', 'aktivasi.simpan', 'logout')) {
            return redirect()->route('aktivasi');
        }

        return $next($request);
    }
}
