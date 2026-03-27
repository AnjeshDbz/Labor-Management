<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionController extends Controller
{
    /**
     * Show the roles list for permission management.
     */
    public function index()
    {
        $roles = Role::with('permissions')->get();
        return view('permissions.index', compact('roles'));
    }

    /**
     * Show the permission assignment form for a specific role.
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        return view('permissions.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Save the permission assignments for a role.
     */
    public function update(Request $request, Role $role)
    {
        $role->permissions()->sync($request->input('permissions', []));
        return redirect()->route('permissions.index')
            ->with('success', "Permissions updated for role: {$role->name}");
    }
}
