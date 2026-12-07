<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActiveCustomer
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user('web')->active) {
            Auth::guard('web')->logout();
            $request->session()->forget(['shipping', 'checkout_token']);
            $request->session()->regenerate(true);

            return to_route('customer.login')->withErrors(['email' => 'Tài khoản đã bị khóa.']);
        }

        return $next($request);
    }
}
