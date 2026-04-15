<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    // API: Get all users
    public function index(Request $request)
    {
        return $request->user()->users()->get();
    }

    // Web: Show users list (Admin only)
    public function webIndex()
    {
        Gate::authorize('manage-users');
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // Web: Update user role
    public function updateRole(Request $request, User $user)
    {
        Gate::authorize('manage-users');
        
        // Prevent admin from removing their own admin status easily
        if ($user->id === $request->user()->id && $request->role !== 'admin') {
            return back()->with('error', 'You cannot remove your own admin privileges.');
        }

        $request->validate([
            'role' => 'required|in:admin,doctor,user'
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', 'User role updated successfully.');
    }
}
