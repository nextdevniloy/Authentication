<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function register(Request $request){
        $data = $request->validate([

        'name' => 'required',
        'email'=> 'required|email',
        'password'=> 'required|min:6|confirmed',
        ]);

        $user = User::create($data);

        if ($user){
            return redirect()->route('login');
        }        
    }


    public function login(Request $request){
            
    $credentails = $request->validate([

        'email'=> 'required|email',
        'password'=> 'required',

        ]);

        if (Auth::attempt($credentails)){
            return view('dashboard');
        }else{
            return redirect()->route('login');
        }
    }

    public function logout(){

        Auth::logout();
        return redirect()->route('login');

    }

    public function dashboardpage(){
           return view('dashboard');
    }
     public function innerpage(){
           return view('riceitem');
    }

    
}
