<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAgeMiddleware
{
    /**
     * Handle an incoming request.
     * Restricts access if user's age (passed via request) is below 18.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $age = $request->input('age');

        // If age is provided and is below 18, redirect to homepage with error
        if ($age !== null && (int) $age < 18) {
            return redirect('/')->with('error', 'You must be 18 or older to access this page.');
        }

        return $next($request);
    }
}
