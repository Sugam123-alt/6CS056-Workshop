<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    // API Registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);


        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);


        // Generate Sanctum token
        $token = $user->createToken('mobile-app')->plainTextToken;


        return response()->json([
            'message' => 'User registered successfully',


            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],


            'token' => $token,


        ], 201);
    }




    // API Login
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);


        $user = User::where('email', $validated['email'])->first();


        // Check whether user exists and password is correct
        if (!$user || !Hash::check($validated['password'], $user->password)) {


            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);


        }


        // Generate a new API token
        $token = $user->createToken('mobile-app')->plainTextToken;


        return response()->json([
            'message' => 'Login successful',


            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],


            'token' => $token,


        ], 200);
    }




    // API Logout
    public function logout(Request $request)
    {
        // Delete the token used for this request
        $request->user()->currentAccessToken()->delete();


        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}