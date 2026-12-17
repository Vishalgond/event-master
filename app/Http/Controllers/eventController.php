<?php

namespace App\Http\Controllers;
use App\Models\User;
use Hash;
use Auth;

use Illuminate\Http\Request;

class eventController extends Controller
{
    public function indexEvent(){
        return view('index');
    }
    public function about(){
        return view('about');
    }
    public function cart(){
        return view('cart');
    }
    public function category(){
        return view('categories');
    }
    public function contact(){
        return view('contact');
    }
    public function decoration(){
        return view ('decorations');
    }
    public function detail(){
        return view('detail');
    }
    public function login(Request $req){
           if($req->isMethod('post')){
                $req->validate([
                'email'=>'required|email',
                'password'=>'required',
                ]);
                $data=$req->only('email','password');
                if(Auth::attempt($data)){
                    return redirect()->route('adminIndex');
                }
            }else{
              return view('login');
            }
        
    }
    public function profile(){
        return view('profile');
    }
    public function signupAuth(Request $req){
        if($req->isMethod('POST')){
            $req->validate([
                'name'=>'required',
                'email'=>'required|email|unique:users,email',
                'phone'=>'required',
                'password'=>'required|min:6'
            ]);
            $vali = new User();
            $vali->name=$req->name;
            $vali->email=$req->email;
            $vali->phone=$req->phone;
            $vali->password=Hash::make($req->password);
            $vali->save();
            return redirect()->route('login')->withSuccess('account is created');
        }
        else{
            return view('signup');
        }
   } 
}
