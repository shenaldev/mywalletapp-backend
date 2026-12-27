<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIsAdmin
{
    /**
     * Allow only admins. API requests get a JSON error, web requests get a login redirect or a 403 page.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->is_admin) {
            return $next($request);
        }

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['message' => 'Unauthorized Access'], 401);
        }

        if (! $request->user()) {
            return redirect()->guest(route('login'));
        }

        abort(403, 'Unauthorized Access');
    }
}
