<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Block anyone who is not an admin from the dashboard.
     *
     * A 403 (rather than a redirect) keeps it obvious that the account is logged
     * in but not permitted. Guests are handled earlier by the `auth` middleware.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->is_admin, 403, 'You do not have access to the admin dashboard.');

        return $next($request);
    }
}
