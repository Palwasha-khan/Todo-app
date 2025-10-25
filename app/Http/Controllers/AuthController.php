<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Symfony\Component\HttpKernel\Event\ViewEvent;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function  loginPost(Request $request){
       
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required'
    ]);

     
    $credentials = $request->only('email', 'password');

     
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate(); // security step
        return redirect()->intended(route('home'));
    }

    
    return redirect()->route('login')
                     ->with('error', 'Invalid Email or Password');
    }


     public function register()
    {
        return view('auth.register');
    }

    public function  registerPost(Request $request){

        $request->validate([
        'name' => 'required',
        'email'    => 'required|email',
        'password' => 'required|min:8'
    ]);
    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = $request->password;
    if($user->save()){
        return redirect(route("login"))->with("success","registration successful");   
    }

    return redirect(route("register"))->with("error","registration failed");
    }

    function logout(){

        Auth::logout();
        return redirect(Route("login"));
    }
}
