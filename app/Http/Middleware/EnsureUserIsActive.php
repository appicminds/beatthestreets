<?php

namespace App\Http\Middleware;

use App\Helpers\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('EnsureUserIsActive middleware triggered');
        if ($request->user()) {
            Log::info('User found in request', ['user_id' => $request->user()->id, 'is_active' => $request->user()->is_active]);
        } else {
            Log::info('No user found in request');
        }

        if ($request->user() && !$request->user()->is_active) {
            Log::warning('Inactive user tried to access a protected route', ['user_id' => $request->user()->id]);
            $request->user()->tokens()->delete();
            return ApiResponse::error(
                'Your account has been deactivated. Please contact support.',
                403,
                null,
                'USER_INACTIVE'
            );
        }

        return $next($request);
    }
}
