<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminPermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Ensure user is an admin
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        // Super Admin bypasses all checks
        if ($user->hasRole('super-admin')) {
            return $next($request);
        }

        // Support multiple permissions separated by pipe '|' or comma ','
        $permissions = is_array($permission)
            ? $permission
            : explode('|', str_replace(',', '|', $permission));

        foreach ($permissions as $perm) {
            $perm = trim($perm);
            if ($user->can($perm) || $user->hasPermissionTo($perm)) {
                return $next($request);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You do not have the required permissions.',
            ], 403);
        }

        abort(403, 'Unauthorized action. You do not have permission to access this resource.');
    }
}
