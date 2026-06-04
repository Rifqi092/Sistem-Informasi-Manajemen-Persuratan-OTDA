<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
public function index()
{
    return view('login.loginindex');
}

public function authenticate( Request $request){
    $credentials = $request->validate([
        'username'=>'required',
        'password'=>'required'
    ]);
    if(Auth::attempt($credentials)){
        $request->session()->regenerate();
        
        if (Auth::user()->level == 1) {
            return redirect()->route('pimpinan.route'); // Arahkan ke route pimpinan
        }
        return redirect()->intended('/');
    }
    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ]);
}
public function logout(Request $request)
{
    Auth::logout();
 
    $request->session()->invalidate();
 
    $request->session()->regenerateToken();
 
    return redirect('/');
}
}
