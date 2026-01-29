<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; 

class AuthController extends Controller
{
    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token
        ]);
    }

    public function insecureLogin(Request $request)
{
    $email = $request->email;
    $password = $request->password;

    $user = DB::select("
        SELECT * FROM users 
        WHERE email = '$email' 
        AND password = '$password'
    ");

    if ($user) {
        return response()->json([
            'message' => 'Login success (INSECURE)',
            'user' => $user
        ]);
    }

    return response()->json(['message' => 'Invalid credentials'], 401);
}
}
