<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, \Closure $next, ...$roles)
{
    $allowedRoutes = ['logout', 'sign-up-the-admin-pannel', '/']; 

    if (in_array($request->path(), $allowedRoutes)) {
        return $next($request);
    }

    $user = session('user');

    if (!$user || !isset($user['usertype'])) {
        return redirect('/')->with('error', 'Please login first.');
    }

    if (!in_array($user['usertype'], $roles)) {
        abort(403, 'Access Denied: You do not have permission.');
    }

    return $next($request);
}
}
