<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Hash;

class AuthController extends Controller
{
    public function registerView() {
        return view('auth.register');
    }

    public function loginView() {
        return view('auth.login');
    }

    public function register(Request $request) {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:5'
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        return redirect('/login')->with('success','Akun berhasil dibuat!');
    }

    public function login(Request $request) {
        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials)){
            return redirect('/dashboard');
        }

        return back()->with('error','Email atau password salah!');
    }

    public function logout() {
        Auth::logout();
        return redirect('/login');
    }
}
