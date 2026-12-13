<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureStaffUser
{
    /**
     * Block authenticated visitors who have no staff role from the admin area.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        $isStaff = $user
            && (
                (int) $user->id === 1
                || (method_exists($user, 'roles') && $user->roles()->exists())
            );

        if (! $isStaff) {
            Auth::logout();
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
