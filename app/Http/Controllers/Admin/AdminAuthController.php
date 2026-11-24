<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request as FacadesRequest;

class AdminAuthController extends Controller
{
    public function loginForm(){

    
        return view('admin_dasboard.auth.login');
    }

    public function submit(Request $request  ){
        $request->validate([
            'email'=>'email|required',
            'password'=>'required',
        ]);
        $credentials=['email'=>$request->email,'password'=>$request->password];
        if(Auth::guard('admin')->attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->route('dashboard.home');

        }else{
            return back()->withErrors(['email'=>'Invalid email or password.']);
        }
    }
}
