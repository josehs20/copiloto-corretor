<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCredits
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user()->credits <= 0) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Créditos insuficientes. Adquira mais créditos para continuar.',
                ], 402);
            }

            return redirect()->route('plans')
                ->with('error', 'Seus créditos acabaram. Adquira mais créditos para continuar.');
        }

        return $next($request);
    }
}