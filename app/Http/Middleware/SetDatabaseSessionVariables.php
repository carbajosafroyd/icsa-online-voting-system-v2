<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SetDatabaseSessionVariables
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            // Set session variables in MySQL so triggers can access them
            DB::statement("SET @auth_user_id = ?", [$user->id]);
            DB::statement("SET @auth_user_name = ?", [$user->name]);
            DB::statement("SET @auth_user_role = ?", [$user->role]);
        } else {
            DB::statement("SET @auth_user_id = NULL");
            DB::statement("SET @auth_user_name = 'System'");
            DB::statement("SET @auth_user_role = NULL");
        }

        return $next($request);
    }
}
