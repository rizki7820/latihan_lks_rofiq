<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function signup(Request $request){
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:users|min:4|max:60',
            'password' => 'required|min:5|max:20']);

        if($validator->fails()){
            return response()->json([
            'errors'  => $validator->errors()
        ]);
        }

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password)
        ]);

        $token = $user->createToken('auth_token');
        return response()->json([
            'status' => "success",
            'token' => $token->plainTextToken
        ], 201);

        }


    public function signin(Request $request){
        $user = User::where('username', $request->username)->first();
        $password = !$user || !Hash::check($request->password, $user->password);

        if($password){
            return response()->json([
                'status'=> "invalid",
                'message' => "Wrong username or password"
            ], 401);
        }

        $token = $user->createToken('auth_token');
        return response()->json([
            'status' => "success",
            'token' => $token->plainTextToken
        ], 200);

    }

    public function signout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => "success"
        ]);
    }
}
