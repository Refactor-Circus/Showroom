<?php

declare(strict_types=1);

namespace Workbench\App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchestra\Workbench\Workbench;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs testbench.yaml's `workbench.user` in on any request a guest makes:
 * to the session on `web` routes and to Passport's `api` guard on the API
 * (unless the request brings its own token), so the served API answers as
 * a signed-in host's would.
 * Testbench only does that at `/`, so opening a dashboard URL directly, or
 * keeping a session from before a rebuild, otherwise left you a guest and
 * hid the screens that need a signed-in user.
 */
class SignInWorkbenchUser
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $email = Workbench::config('user');

        if (app()->runningUnitTests() || ! is_string($email) || $email === '') {
            return $next($request);
        }

        if ($request->hasSession() && Auth::guest()) {
            $user = Auth::getProvider()->retrieveByCredentials(['email' => $email]);

            if ($user !== null) {
                Auth::login($user);
            }
        } elseif (! $request->hasSession() && $request->bearerToken() === null) {
            $user = Auth::getProvider()->retrieveByCredentials(['email' => $email]);

            if ($user !== null) {
                Auth::guard('api')->setUser($user);
            }
        }

        return $next($request);
    }
}
