<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Hash;
use App\Models\User;
use App\Models\Category;


class AdminController extends Controller
{
    public function AdminIndex(){
        return view('admin.index');
    }
    public function addUser(Request $req){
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
            return redirect()->back()->withSuccess('User created successfully');
         }
        else{
            return view('admin.add-user');
        } 
    }
    public function viewUser(){
        $data=User::all();
        return view('admin.view-user',['record'=>$data]);
    }
    public function addCategory(Request $req){
         if($req->isMethod('POST')){
            $req->validate([
                'category_name'=>'required',
                'setup_count'=>'required',
                'image'=>'required',
                'thumbnail'=>'required',
                'description'=>'required'
            ]);
            $image = $req->file('image')->store('images');
            $thumbnail = $req->file('image')->store('thumbnail');
            $vali = new Category();
            $vali->category_name=$req->category_name;
            $vali->setup_count=$req->setup_count;
            $vali->image=$image;
            $vali->thumbnail=$thumbnail;
            $vali->description=$req->description;
            $vali->save();
            return redirect()->back()->withSuccess('Category created successfully');
         }
        else{
            return view('admin.add-category');
        } 
    }

    public function viewCategory(){
        $data=Category::all();
        return view('admin.view-category',['record'=>$data]);
    }

    public function deleteCategory($id){
        Category::where('id',$id)->delete();
        return redirect()->back()->withSuccess('Category Deleted successfully');
    }

    public function updateCategory(Request $req,$id){
        $cat = Category::find($id);
        if($req->isMethod('post')){
            $req->validate([
                'category_name'=>'required',
                'setup_count'=>'required',
                'description'=>'required'
            ]);
            if($req->hasFile('image')){
                $image = $req->file('image')->store('images');
                $cat->image=$image;
            }
            if($req->hasFile('thumbnail')){
                $thumbnail = $req->file('image')->store('thumbnail');
                $cat->thumbnail=$thumbnail;
            }
            $cat->category_name=$req->category_name;
            $cat->setup_count=$req->setup_count;
            $cat->description=$req->description;
            $cat->save();
            return redirect()->route('viewCategory')->withSuccess('Category created successfully');
        }else{
            return view('admin.update-category',['record'=>$cat]);
        }
    }
}
