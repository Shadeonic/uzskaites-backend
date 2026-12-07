<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // <--- vieta, kur atrodas $user
use Illuminate\Support\Facades\Hash; // <---- lai strādātu Hash::check($credentials['password'], $user->password);

class AuthController extends Controller
{
    public function login(Request $request) {
        // Validācija
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',            
        ]);

        // Pārliecināties, ka tāds user tiešām eksistē -> iegūstu 1. ierakstu, kas sakrīt
        $user = User::where('email', $credentials['email'])->first();

        // Pārbaude, ka parole sakrīt ar saglabāto
        // Hash::check($credentials['password'], $user->password); // ievadītā parole, parole db

        if (!$user || !Hash::check($credentials['password'], $user->password)){
            return response()->json(['message' => 'Invalid email or password'], 401); // Kļūdas notifs
        }

        $token = $user->createToken('auth')->plainTextToken;
        return response()->json(['message' => 'Successfully', 'token' => $token], 200); // atgriežu ziņu + token
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Successfully logged out'], 200);
    }
}
