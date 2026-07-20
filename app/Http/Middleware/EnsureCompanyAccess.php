<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->company_id) {
            abort(403, 'User is not associated with a company.');
        }

        if ($user->company && ! $user->company->is_active) {
            abort(403, 'Company is inactive.');
        }

        return $next($request);
    }
}
