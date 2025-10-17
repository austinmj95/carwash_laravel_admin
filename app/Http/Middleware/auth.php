<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class auth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        var_dump("DDD");
        die();
        $headers = apache_request_headers();
        $token = $headers['Authorization'];
        if (empty($token)) {
            return response()->json(['status' => false, 'Message' => 'Plases Enter Token'], 401);
        }
        return $next($request);
    }
}
