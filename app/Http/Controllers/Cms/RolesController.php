<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\RoleChangedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filterRole = $request->input('role');

        // Group permissions by resource prefix (e.g. "view-users" → "users")
        $permissions = Permission::orderBy('name')->get();

        $grouped = $permissions->groupBy(function ($p) {
            $parts = explode('-', $p->name, 2);
            return $parts[1] ?? $p->name;
        })->sortKeys();

        $roles = Role::with('permissions')->orderBy('name')->get();

        $actions = $permissions->map(function ($p) {
            return explode('-', $p->name, 2)[0] ?? '';
        })->unique()->sort()->values();

        // Users query for the role-assignment tab
        $usersQuery = User::with('roles')
            ->when($search, fn($q) => $q->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            }))
            ->when($filterRole, fn($q) => $q->role($filterRole))
            ->orderBy('name');

        $users = $usersQuery->paginate(20)->withQueryString();

        return view('cms.roles.index', compact(
            'grouped',
            'roles',
            'actions',
            'users',
            'search',
            'filterRole'
        ));
    }

    /**
     * Toggle a single permission on/off for a role.
     * Called via AJAX POST from the permission matrix.
     */
    public function togglePermission(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name',
            'permission' => 'required|string|exists:permissions,name',
            'granted' => 'required|boolean',
        ]);

        $role = Role::findByName($request->role);
        $permission = Permission::findByName($request->permission);

        if ($request->boolean('granted')) {
            $role->givePermissionTo($permission);
        } else {
            $role->revokePermissionTo($permission);
        }

        // Clear Spatie's cached permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return response()->json(['ok' => true]);
    }

    /**
     * Assign a role to a user (replaces all existing roles).
     */
    public function assignRole(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name',
        ]);

        $oldRoles = $user->getRoleNames()->toArray();
        $user->syncRoles([$request->role]);

        $newRoles = $user->fresh()->getRoleNames()->toArray();

        if ($oldRoles !== $newRoles) {
            $user->notify(new RoleChangedNotification($newRoles));
        }

        return back()->with('success', "Role updated to \"{$request->role}\" for {$user->name}.");
    }
}
