<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CmsAccess
{
    protected array $allowedRoles = [
        'Super Admin',
        'Admin',
        'Editor',
        'Manager',
    ];

    public function handle(Request $request, Closure $next): mixed
    {
        if (!Auth::check()) {
            return redirect()->route('cms.login');
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('cms.login')->withErrors([
                'email' => 'Your account has been deactivated.',
            ]);
        }

        if (!$user->hasAnyRole($this->allowedRoles)) {
            Auth::logout();
            return redirect()->route('cms.login')->withErrors([
                'email' => 'You do not have permission to access the CMS.',
            ]);
        }

        return $next($request);
    }
}
