<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Gate;

class AuthController extends Controller
{
    /**
     * Handle an incoming API registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // Needs 'password_confirmation' in JSON
            'device_name' => 'required|string', // E.g., 'Postman', 'Android'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'doctor', // Set default role to doctor
        ]);

        // Fire the Registered event to trigger the Email Verification Notification!
        event(new Registered($user));

        // Automatically log them in by issuing a new API token
        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'message' => 'User successfully registered! Please check your email to verify your account.',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    /**
     * Handle an incoming API authentication request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required', 
            // E.g., 'Postman', 'iPhone', etc.
            // 'role' => 'required|string|in:admin,doctor,user',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Revoke all old tokens (Optional, but good for security)
        $user->tokens()->delete();

        // Create a new token
        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Update a user's role (Only allowed for admins).
     */
    public function updateRole(Request $request, $id)
    {
        // 1. Check if the current user has permission using the 'manage-users' Gate
        Gate::authorize('manage-users');

        // 2. Validate the new role
        $request->validate([
            'role' => 'required|string|in:admin,doctor,user',
        ]);

        // 3. Find the user and update the role
        $targetUser = User::findOrFail($id);
        $targetUser->update(['role' => $request->role]);

        return response()->json([
            'message' => "User role successfully updated to {$request->role}.",
            'user' => $targetUser
        ]);
    }
}
