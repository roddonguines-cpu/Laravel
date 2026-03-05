<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Require authentication first
        if (!auth()->check()) {
            return redirect('login');
        }

        $user = auth()->user();
        $userRole = optional($user->role)->name;

        // Iterate through accepted roles to text if user has permission
        foreach ($roles as $role) {
            // Split if passed as a comma-separated string `role:Admin,Super Admin`
            $parsedRoles = explode(',', $role);
            
            foreach ($parsedRoles as $parsedRole) {
                if ($userRole === trim($parsedRole)) {
                    return $next($request);
                }
            }
        }

        // If the role didn't match any accepted roles, abort with 403 Forbidden
        abort(403, 'Unauthorized access.');
    }
}
