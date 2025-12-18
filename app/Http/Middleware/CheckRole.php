<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Get user's role as integer
        $userRole = is_numeric($user->role) ? (int)$user->role : (int)$user->role;
        
        // Convert role parameters to integers (1=admin, 2=manager, 3=team_member)
        $allowedRoles = array_map(function($role) {
            // Handle both numeric string "1" and integer 1
            if (is_numeric($role)) {
                return (int)$role;
            }
            // Legacy support for string roles
            $roleMap = [
                'admin' => 1,
                'manager' => 2,
                'team_member' => 3,
            ];
            return $roleMap[$role] ?? null;
        }, $roles);
        
        if (!in_array($userRole, $allowedRoles)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
