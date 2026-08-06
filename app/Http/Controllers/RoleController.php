<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions', 'users')->orderBy('name')->get();
        $permissions = Permission::orderBy('name')->get();

        return view('roles.index', compact('roles', 'permissions'));
    }

    public function updatePermissions(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $oldPermissions = $role->permissions->pluck('name')->toArray();

        $role->permissions()->sync($validated['permissions'] ?? []);

        $newPermissions = $role->fresh('permissions')->permissions->pluck('name')->toArray();

        AuditLog::record('role.permissions_update', $role,
            ['permissions' => $oldPermissions],
            ['permissions' => $newPermissions]
        );

        return back()->with('success', "Updated permissions for {$role->name}.");
    }
}
