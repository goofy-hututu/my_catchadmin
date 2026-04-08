<?php

namespace App\Tenancy\Middleware;

use App\Tenancy\TenancyManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InitializeTenancyByDomain
{
    public function __construct(protected TenancyManager $tenancy)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (app()->runningInConsole()) {
            return $next($request);
        }

        $initialized = $this->tenancy->initializeFromRequest($request);

        if (! $initialized) {
            abort(
                (int) config('tenancy.abort_status_when_not_found', 404),
                'Tenant not found for current domain'
            );
        }

        return $next($request);
    }
}
