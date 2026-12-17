<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class Authenticate extends Middleware
{
    /**
     * Override handle function and pass Bearer token from cookies to request header
     *
     * @param  Request  $request
     * @param  string  ...$guards
     */
    public function handle($request, Closure $next, ...$guards): mixed
    {
        $token = $request->cookie(config('app.auth.token_name'));

        if (is_string($token) && $token !== '') {
            $decToken = false;
            try {
                $decToken = Crypt::decryptString($token);
            } catch (DecryptException $e) {
                $decToken = false;
            }

            if ($decToken) {
                $request->headers->set('Authorization', 'Bearer '.$decToken);
            }
        }

        return $next($request);
    }
}
