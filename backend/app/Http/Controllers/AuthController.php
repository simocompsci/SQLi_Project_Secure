<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'      => 'nullable|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8',
        ]);

        try {
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
            ]);

            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'status'  => 'success',
                'message' => 'User created successfully.',
                'token'   => $token,
                'user'    => $user->only(['id','name','email']),
            ], 201);

        } catch (\Exception $e) {
            report($e); // log internally, no leak to client

            return response()->json([
                'status'  => 'error',
                'message' => 'Registration failed.',
            ], 500);
        }
    }

    /**
     * Login user and generate token
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'     => 'required|email',
            'password'  => 'required|string',
        ]);

        try {
            // get user by email
            $user = User::where('email', $request->email)->first();

            // fail if user not found OR password invalid
            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Invalid credentials.',
                ], 401);
            }

            // generate new token
            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'status'  => 'success',
                'message' => 'Login successful.',
                'user'    => $user->only(['id', 'name', 'email']),
                'token'   => $token,
            ]);

        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Login error.',
            ], 500);

        }
        dd($request->all());
    }

    /**
     * Logout user and revoke token
     */
    public function logout(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthenticated.',
            ], 401);
        }

        try {
            if ($user->currentAccessToken()) {
                $user->currentAccessToken()->delete();
            } else {
                $user->tokens()->delete(); // fallback
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Successfully logged out.',
            ]);

        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Logout error.',
            ], 500);
        }
    }
}
