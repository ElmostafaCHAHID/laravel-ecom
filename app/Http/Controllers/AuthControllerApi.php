<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class AuthControllerApi extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'pass'  => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        {if (!$user || $user->pass !== md5($request->pass)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials'],
            ]);
        }}


        return response()->json([
            'token' => $user->createToken('api-token')->plainTextToken,
            'user'  => $user
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}



