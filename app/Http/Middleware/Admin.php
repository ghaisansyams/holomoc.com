<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user && (int) $user->role === 0 && (int) $user->status === 1) {
            return $next($request);
        }

        abort(403, 'Administrator access only.');
    }
}
