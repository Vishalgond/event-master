<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
Use Hash;

class AuthController extends Controller
{
//    public function signupAuth(Request $req){
//         if($req->isMethod('POST')){
//             $req->validate([
//                 'name'=>'required',
//                 'email'=>'required|email|unique:users,email',
//                 'phone'=>'required',
//                 'password'=>'required|min:6'
//             ]);
//             $vali = new User();
//             $vali->name=$req->name;
//             $vali->email=$req->email;
//             $vali->phone=$req->phone;
//             $vali->password=Hash::make($req->password);
//             $vali->save();
//             return redirect()->route('login')->withSuccess('account is created');
//         }
//         else{
//             return view('signup');
//         }
//    } 
}
