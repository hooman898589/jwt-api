<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // ۱. اعتبارسنجی
        $validator = $request->validate([
            'email' => 'required|email|unique:users|max:255|string',
            'password' => 'required|string|min:6|confirmed', // حواست باشه فیلد password_confirmation هم باید ارسال بشه
            'name' => 'required|string|min:3|max:255',
        ]);

        // ۲. هش کردن پسورد قبل از ساخت کاربر

        // ۳. ساخت کاربر
        $user = User::create($validator);

        // ۴. لاگین و دریافت توکن
        $token = auth("api")->login($user);

        return response()->json(['token' => $token], 200);
    }

    public function profile(request $request)
    {
        $name=auth("api")->user()->name;
        $email=auth('api')->user()->email;


        return response()->json(["name"=>$name,"email"=>$email]);
    }

    public function login(Request $request){
        $validator = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ]);
        $credentials = $request->only('email', 'password');
        $token = auth("api")->attempt($credentials);
        if (!$token) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return response()->json(['token' => $token], 200);

    }


    public function logout(){
        auth("api")->logout();
        return response()->json(['message' => 'Successfully logged out'],200);
    }
}
