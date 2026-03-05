<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function roles()
    {
        $users = \App\Models\User::with('role')->get();
        $roles = \App\Models\Role::all();
        return view('admin.roles', compact('users', 'roles'));
    }

    public function updateRole(\Illuminate\Http\Request $request, \App\Models\User $user)
    {
        $user->update(['role_id' => $request->role_id]);
        
        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Updated User Role',
            'description' => "Changed role for {$user->name}."
        ]);
        
        return back()->with('success', 'User role updated successfully.');
    }
}
