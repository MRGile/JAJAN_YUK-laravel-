<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCashierRole
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->role === 'cashier', 403);
        abort_unless($request->user()->status === 'active', 403);
        abort_unless((int) $request->route('tenantId') === (int) $request->user()->tenant_id, 404);
        return $next($request);
    }
}
