<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (session("username") == null) {
            return redirect("/");
        }

        if (session('role_id') != 2) {
            // echo "yang login bukan user";
            return redirect("/");
            // return response()->json(['message' => "yang login bukan user"]);
        }

        return $next($request);
    }
}
