<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DetectDataTablesAjax
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('draw') && !$request->ajax()) {
            $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        }
        return $next($request);
    }
}
