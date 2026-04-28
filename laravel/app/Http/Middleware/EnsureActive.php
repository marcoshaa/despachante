<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureActive
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && !$request->user()->active) {
            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'Conta suspensa. Entre em contato com o suporte.']);
        }

        return $next($request);
    }
}
