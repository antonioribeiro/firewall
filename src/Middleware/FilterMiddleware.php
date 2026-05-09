<?php

declare(strict_types=1);

namespace PragmaRX\Firewall\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

abstract class FilterMiddleware extends Middleware
{
    protected function isEnabled(): bool
    {
        return (bool) config('firewall.enabled', false);
    }

    /**
     * Handle incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->isEnabled()) {
            return $next($request);
        }

        $response = $this->filter($request);

        if ($response instanceof Response) {
            return $response;
        }

        return $next($request);
    }

    /**
     * Apply filter logic.
     * Return Response to block request, or null to allow.
     */
    abstract protected function filter(Request $request): ?Response;
}
