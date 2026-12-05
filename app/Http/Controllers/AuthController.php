<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequests;
use App\Http\Requests\LoginRequests;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showReg() {
        return view("auth.register");
    }

    public function showLogin(){
        return view("auth.login");
    }

    public function register(AuthRequests $request){
        $data=$request->validated();
        User::create([
            "login"=> $data["login"],
            "fio"=> $data["fio"],
            "email"=> $data["email"],
            "phone"=> $data["phone"],
            "password"=>Hash::make($data["password"]),
            "role"=> 'user',
        ]);
        return redirect()->route("login")->with("success","Регистрация прошла успешно!");
    }

    public function login(LoginRequests $request){
        $cred=$request->validated();
        if(Auth::attempt(['login' => $cred['login'], 'password' => $cred['password']], true)){
            $request->session()->regenerate();
            return redirect()->route("dashboard")->with("success","Добро пожаловать!");
        }
        return back()->withErrors(["login"=>'Неверный логин или пароль']);
    }
    
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    
    
    
}
