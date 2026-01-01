<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        // // View
        // $this->middleware('permission:view users')->only('index');

        // // // Create
        // // $this->middleware('permission:create users')->only(['create', 'store']);

        // // Edit
        // $this->middleware('permission:edit users')->only(['edit', 'update']);

        // // Delete
        // // $this->middleware('permission:delete users')->only('destroy');

        // // Manager override
        // $this->middleware('role:manager');
    }

    public function index()
    {
        $users = \App\Models\User::paginate(5);
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = \App\Models\User::findOrFail($id);
        $roles = \Spatie\Permission\Models\Role::all();
        return view('users.edit', compact('users', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */ public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'roles' => 'array'
        ]);

        $user = \App\Models\User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Sync permissions (Spatie)
        $user->syncRoles($request->roles ?? []);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
