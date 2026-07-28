<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    public function index()
    {
        $roles = \Spatie\Permission\Models\Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        \Spatie\Permission\Models\Role::create([
            'name' => $request->name,
            'description' => $request->description,
            'guard_name' => 'web'
        ]);

        return redirect()->back()->with('success', 'Role created successfully.');
    }

    public function permissions($id)
    {
        $role = \Spatie\Permission\Models\Role::findOrFail($id);
        $permissions = \Spatie\Permission\Models\Permission::all();

        // Group permissions by their prefix (e.g. 'menu', 'driver')
        $groupedPermissions = $permissions->groupBy(function ($permission) {
            return explode('.', $permission->name)[0];
        });

        return view('admin.roles.permissions', compact('role', 'groupedPermissions'));
    }

    public function updatePermissions(Request $request, $id)
    {
        $role = \Spatie\Permission\Models\Role::findOrFail($id);
        $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name', // Validate based on permission name string
        ]);

        $role->syncPermissions($request->permissions ?? []);

        return redirect()->back()->with('success', 'Permissions updated successfully.');
    }

    public function destroy($id)
    {
        $role = \Spatie\Permission\Models\Role::findOrFail($id);

        // Check if role is assigned to any user
        $userCount = \App\Models\User::role($role->name)->count();

        if ($userCount > 0) {
            // Get names of first few users for the alert
            $users = \App\Models\User::role($role->name)->take(3)->pluck('name')->implode(', ');
            $msg = "Cannot delete role '{$role->name}' because it is assigned to {$userCount} users (e.g. {$users}...). Please reassign them first.";
            return redirect()->back()->with('error', $msg);
        }

        $role->delete();
        return redirect()->back()->with('success', 'Role deleted successfully.');
    }
}
