<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActiveUser
{
    public function handle(Request $r, Closure $next)
    {
        if ($r->user() && $r->user()->status !== 'active') {
            Auth::logout();
            $r->session()->invalidate();
            $r->session()->regenerateToken();
            if ($r->expectsJson()) {
                return response()->json(['message' => 'Account inactive.'], 403);
            }
            return redirect('/login')->withErrors(['account' => 'Account inactive. Contact SMTC.']);
        } $response = $next($r);
        $response->headers->set('Cache-Control', 'no-store, private');
        return $response;
    }
}
