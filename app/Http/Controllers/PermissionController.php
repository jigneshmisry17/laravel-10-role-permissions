<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function __construct()
    {
        // View
        $this->middleware('permission:view permissions')->only('index');

        // Create
        $this->middleware('permission:create permissions')->only(['create', 'store']);

        // Edit
        $this->middleware('permission:edit permissions')->only(['edit', 'update']);

        // Delete
        $this->middleware('permission:delete permissions')->only('destroy');

        // Manager override
        $this->middleware('role:admin|staff');
    }

    public function index()
    {
        $permissions = Permission::paginate(2);
        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        return view('permissions.create');
    }

    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name|max:255',
        ]);

        Permission::create(['name' => $request->name]);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name,' . $id . '|max:255',
        ]);

        $permission = Permission::findById($id);
        $permission->update(['name' => $request->name]);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    public function destroy($id)
    {
        Permission::findById($id)->delete();

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }
}
