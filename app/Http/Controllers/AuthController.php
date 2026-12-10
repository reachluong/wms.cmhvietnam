<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Authentication function
     */
    // Login
    public function login(Request $request) 
    {
        // 1. Data validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required', 
        ]);
        // 2. Find user by email
        $user = User::where('email', $request->email)->first();
        // 3. Compare input password to hash password
        if (!$user || !Hash::check($request->password, $user->password )) {
            return response()->json([
                'message' => 'Invalid email or password!',
            ], 401); 
        }
        // 4. Create Token using sanctum
        $token = $user->createToken('wms_auth_token')->plainTextToken;
        // 5. Return the result for Frontend
        return response()->json([
            'message'=> 'Login successful',
            'token'=> $token,
            'user'=> [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'avatar_path' => $user->avatar_path,
            ],
        ], 200);
    }
    // Logout
    public function logout(Request $request)
    {
        // Delete current Token
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout successful']);
    }
}
