<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(){
        return view('auth.login');
    }

    public function showRegister(){
        return view('auth.sign_up');
    }

    public function login(){
        
    }

    public function register(){
        
    }

    public function logout(){
        
    }
}
