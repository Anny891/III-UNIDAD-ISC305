<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    //
    public function login(Request $request){
        $dato = $request->validate([
            'username'=> 'required|string',
            'password'=> 'required'
        ]);

         $user = User::where('username', $dato['username'])->first();

         if(!$user || !Hash::check($dato['password'], $user->password)){
            return response()->json([
                 'message' => 'Credenciales incorrectas.'
            ], 401);
         }

         $token = $user->createToken(
            'postman', ['*'], now()->addHours(2)
        )->plainTextToken;


        return response()->json([
            'token_type' => 'Bearer',
            'access_token' => $token,
            'expires_in' => 7200,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
            ],
        ], 200);
    }

    public function me(Request $request) {

        $user = $request->user();
        return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'username' => $user->username
    ], 200);

    }

     public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Token revocado correctamente.'
        ], 200);
     }
 }

   

