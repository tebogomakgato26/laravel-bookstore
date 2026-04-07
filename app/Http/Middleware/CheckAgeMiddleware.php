<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAgeMiddleware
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
        // Get 'age' from request input (GET, POST, or query)
        $age = $request->input('age', 0); 

        // Redirect if under 18
        if ($age < 18) {
            return redirect('/')->with('error', 'You must be 18 or older to access this page.');
        }

        // Continue request
        return $next($request);
    }
}