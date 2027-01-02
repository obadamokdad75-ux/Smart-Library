<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'string|max:20|required',
            'phone' => 'string|max:10|max:10|required||unique:users,phone|starts_with:09',
            'password' => 'string|min:8|required|confirmed',
            'verified_email' => 'nullable|unique:users,email',
        ]);

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->input('verified_email'),
            'password' => Hash::make($request->password),
        ]);
       return response()->json([
    'massage' => 'User registered successfully',
    'User'    => $user,
    'Token'   => $user->createToken('auth_Token')->plainTextToken,
], 201);
    }


    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|starts_with:09',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('phone', 'password'))) {
            return response()->json([
                'message' => 'invalid phone or password',
            ], 401);
        }

        $user  = User::where('phone', $request->phone)->firstOrFail();
        $token = $user->createToken('auth_Token')->plainTextToken;

        return response()->json([
            'message' => 'Login successfully',
            'User'    => $user,
            'Token'   => $token
        ], 200);
    }


    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
