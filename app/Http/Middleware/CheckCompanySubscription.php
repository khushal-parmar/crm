<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCompanySubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        if ($user->company_id === null) {
            return $next($request);
        }

        if ($request->routeIs('logout') || $request->routeIs('subscription.expired')) {
            return $next($request);
        }

        $company = $user->company;

        if (!$company || !$company->isSubscriptionActive()) {
            return redirect()->route('subscription.expired');
        }

        return $next($request);
    }
}