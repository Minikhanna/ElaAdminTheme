<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    
  public function login()
  {
    return view ("auth.login");
  }
   function loginpost(Request $request)
  {
    $request->validate([
      
      "email"=>"required|email",
      "password"=>"required",
    ]);
    $credentials = $request ->only("email","password");
    if (Auth::attempt($credentials)){
     return redirect()->intended(route("home"));
    }
    return redirect()->route("login")->with("error","login failed");

  }
  public function register()
  {
    return view ("auth.register");
  }
  function registerpost(Request $request){
    $request->validate([
      "name"=>"required",
      "email"=>"required|email",
      "password"=>"required",
    ]
    );
    $user = new User();
    $user ->name = $request->name;
    $user ->email = $request->email;
    $user ->password = Hash::make($request ->password);
  if($user->save()) {
    return redirect()->route('register')->with("success","User created successfully ");
   }
   
   return redirect()->route('login')->with('error', 'Failed to create account.');
  }



}
