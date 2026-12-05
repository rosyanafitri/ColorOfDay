<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;
 
class AuthController extends Controller
{
    // register method
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
 
        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user
        ], 201);
    }
 
    // login method
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
 
        $token = auth('api')->attempt($credentials);
 
        if (!$token) {
 
            return response()->json([
                'message' => 'Invalid email or password'
            ], 401);
        };
 
        return response()->json([
            'message' => 'Login successfully',
            'user' => auth('api')->user(),
            'token' => $token
        ]);
    }
 
    public function me()
    {
        return response()->json([
            'user' => auth('api')->user()
        ], 200);
    }
 
    public function logout()
    {
        auth('api')->logout();
 
        return response()->json(["message" => 'Successfully logged out']);
    }
}