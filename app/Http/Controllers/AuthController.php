<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function check(Request $request)
    {
     $nb=User::
     where('email',"=",$request->input('email'))
     ->where('pass',"=",md5($request->input('pass')))
     ->count();

     $user = User::where('email',"=",$request->input('email'))->get();
     if($nb){
        $request->session()->put('user_id', $user[0]->id);
        $request->session()->put('email', $user[0]->email);
        $request->session()->put('privelege', $user[0]->privelege);
         $request->session()->put('cart', array());
        return redirect('/prods');
     }else{
        return redirect('/login')->with('msg', 'Invalid email or password');
     }
    }

    public function logout(Request $request)
    {
        $request->session()->forget('user_id');
        return redirect('/login');
    }
}
