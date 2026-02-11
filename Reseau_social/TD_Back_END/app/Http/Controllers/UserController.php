<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function signup(Request $request){
        $validateData= $request->validate([
            "email"=>"required|unique:users"
        ]);
        $user=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password)
        ]);
        return response()->json([
            'message'=>'inscription reussie',
            'user' => $user
        ]);

    }
    public function signin(Request $request){
        $credentials = $request->validate([
                'email'=>'required|email',
                'password'=>'required'
        ]);

        if(Auth::attempt($credentials)){
            $user = Auth::user();
            $token = $user->createToken('auth-token')->plainTextToken;
            return response()->json([
                'message'=> 'connexion réussie',
                'user'=> $user,
                'token'=> $token
            ]);
        }
        return response()->json([
            'message'=>'identifiant incorrect'
        ],401);
    }
 }

