<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();

        return response()->json([
            'success' => true,
            'data' => $users,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Execute strict data validation to protect system integrity
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|unique:users,email',
            'company_id' => 'nullable|exists:companies,id',
            'role' => 'nullable|string',
            'phone' => 'nullable|string',
            'avatar_path' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'password' => 'required|string|min:8',
        ],[
            // Error message for email
            'email.unique' => 'This email is already in use',
            'email.required' => 'Email is mandatory',
            'password.required' => 'Password is required for new user',
        ]);
        try {

            // Hash password before saving to database
            $validated['password'] = Hash::make($request->password);

            // Generate email_verified_at 
            $validated['email_verified_at'] = now();
            // Handle file upload if avatar image is provided in the request
            if ($request->hasFile('avatar_path')) {
                // Save file into 'store/app/public/avatars' folder
                $path = $request->file('avatar_path')->store('avatars', 'public');
                //Generate full URL link and assign it back to validated data array
                $validated['avatar_path'] = asset('storage/' . $path);
            }

            //Create User
            $user = User::create($validated);
            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user,
            ]); 
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Create User failure: ' . $e->getMessage());
            // Return Error
            return response()->json([
                'success' => false,
                'message' => 'Internal server error occurred!'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $users = User::find($id);

        if(!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Users not found',
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $users,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $user = User::find($id);

        if(!$user)
        {
            return response()->json([
                'success' => false,
                'message' => 'User not found!'
            ], 404);
        }
        
        $validated = $request->validate([
            'name'          => 'sometimes|string|max:255',
            'email'         => 'nullable|string|unique:users,email,' . $id,
            'company_id'    => 'nullable|exists:companies,id',
            'role'          => 'nullable|string',
            'phone'         => 'nullable|string',
            'avatar_path'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'is_active'     => 'nullable|boolean',
            'password'      => 'nullable|string|min:8',
        ],[
            // Error message for email
            'email.unique' => 'This email is already in use'
        ]);

        try {
            // Generate hash password
            if($request->filled('password')){
                $validated['password'] = Hash::make($request->password);
            } else{
                unset($validated['password']);
            }
             
            // Generate email_verified_at
            $validated['email_verified_at'] = now();
            //Handle file upload avatar_path
            if($request->hasFile('avatar_path')){
                $path = $request->file('avatar_path')->store('avatars', 'public');
                $validated['avatar_path'] = asset('storage/' . $path);
            }
            $user->update($validated);
            return response()->json([
                'success' => true,
                'message' => 'User updated successfully!',
                'data' => $user,
            ], 200);

        } catch (\Exception $e) {
            //Log 
            Log::error('Edit User Failure:' .$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Internal server error occurred!'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if(!$user){
            return response()->json([
                'success' => false,
                'message' => 'User not found!',
            ]);
        }

        $user->delete();
        return response()->json([
            'success' => true,
            'message' => 'Delete user successfully!'
        ]);
    }
}
