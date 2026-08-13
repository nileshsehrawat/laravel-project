<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json([ 'message' => 'Invalid credentials',], 401);
        }

        return response()->json([ 'token' => $token, 'token_type' => 'Bearer',]);
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([ 'message' => 'Successfully logged out',]);
    }
}
