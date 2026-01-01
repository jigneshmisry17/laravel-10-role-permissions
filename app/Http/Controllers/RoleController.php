<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    
    public function __construct()
    {
        // View
        $this->middleware('permission:view roles')->only('index');

        // Create
        $this->middleware('permission:create roles')->only(['create', 'store']);

        // Edit
        $this->middleware('permission:edit roles')->only(['edit', 'update']);

        // Delete
        $this->middleware('permission:delete roles')->only('destroy');

        // Manager override
        $this->middleware('role:admin|staff');
    }

    public function index()
    {
        $roles = Role::orderBy('name', 'desc')->paginate(5);
        return view('roles.index', compact('roles'));
    }
    public function create()
    {
        $permissions = Permission::orderBy('name', 'ASC')->get();
        return view('roles.create', compact('permissions'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'required|array|min:1',
        ]);

        $role = Role::create(['name' => $request->name]);
        foreach ($request->permissions as $permission) {
            $role->givePermissionTo($permission);
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }
    public function show($id)
    {
        //
    }
    public function edit($id)
    {
        $permissions = Permission::orderBy('name', 'ASC')->get();
        $role = Role::findOrFail($id);
        return view('roles.edit', compact('role', 'permissions'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'array' // important
        ]);

        $role = Role::findOrFail($id);

        // Update role name
        $role->update([
            'name' => $request->name,
        ]);

        // Sync permissions (VERY IMPORTANT)
        $role->syncPermissions($request->permissions ?? []);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
