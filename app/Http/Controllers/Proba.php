<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class Proba extends Controller
{
    public function reg(Request $req){
        $name=$req->input("name");
        $email=$req->input("email");
        $pass=$req->input("pass");

        $user=User::create([
            'name'=>$name,
            'email'=>$email,
            'password'=>$pass,
        ]);
        Auth::login($user);
        return $name;
    }
    public static function reg2(){
        return "daa";
    }
}
