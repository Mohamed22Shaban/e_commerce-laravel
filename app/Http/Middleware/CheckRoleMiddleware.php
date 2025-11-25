<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleMiddleware
{
    // public function handle(Request $request, Closure $next): Response
    // {
    //     if (!$request->user()) {
    //         return redirect()->route('index');
    //     }

    //     if ($request->user()->role !== "admin") {
    //         return abort(403, "Not allowed");
    //     }

    //     return $next($request);
    // }


}
