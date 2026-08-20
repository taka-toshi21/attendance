<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(){
        return view('register');
    }

    public function login(){
        return view('login');
    }

    public function loginAdmin(){
        return view('loginAdmin');
    }

    public function authAdmin(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials['role'] =1;

        if(!Auth::attempt($credentials, $request->boolean('remember'))){
            throw ValidationException::withMessage([
                'email' => __('Auth.failed'),
            ]);
        }

        $request->session()->regenerate();
        return redirect()->intended(route('attendListAdmin'));
    }
}
