<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\contracts\JWTSubject;
use Tymon\JWTAuth\JWT;
use Tymon\JWTAuth\Exceptions\JWTException;
class userscontroller extends Controller
{
    public function  register(Request $request)
    {

        // Validate the request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);
        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            //   'password' => bcrypt($request->password)
            'password' => Hash::make($request->password)
        ]);

        // Generate a token for the user
        $token = JWTAuth::fromUser($user);
        // auth()->login
        // Return the response
        return response()->json([
            'message' => 'User successfully registered',
            'user' => $user,
            'token' => $token
        ], 201);
    }


    public function  login(Request $request)
    {

        // Validate the request data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }
        $token = JWTAuth::fromUser($user);
        return response()->json([
            'message' => 'User successfully logged in',
            'user' => $user->makeHidden(['password']),
            'token' => $token
        ]);
    }

    public function  Dashboard(Request $request)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            return response()->json([
                'message' => 'User successfully authenticated',
                'user' => $user,
            ]);
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json([
                'message' => 'Token is invalid',
            ], 401);
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return response()->json([
                'message' => 'Token has expired',
            ], 401);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Authorization token not found or invalid',
            ], 401);
        }
    }

    public function logout(Request $request)
    {
        try {
            $token = JWTAuth::getToken();
            if (!$token) {
                return response()->json([
                    'message' => 'Token is required',
                ], 400);
            }
            JWTAuth::invalidate($token);
            return response()->json([
                'message' => 'User successfully logged out',
            ]);
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json([
                'message' => 'Sorry, user cannot be logged out',
            ], 401);
        }
    }
}
