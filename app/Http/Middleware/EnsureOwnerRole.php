<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerRole
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->role === 'owner', 403);
        abort_unless($request->user()->status === 'active', 403);
        abort_unless($request->user()->ownedTenant()->exists(), 404);
        return $next($request);
    }
}
