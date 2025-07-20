<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRoleType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $roleType
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $roleType)
    {
        $user = Auth::user();
        
        if (!$user || !$user->role || $user->role->role_type !== $roleType) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin yang diperlukan.');
        }
        
        return $next($request);
    }
}