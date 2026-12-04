<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class ViewController
{
    public function index(){
        $blogs = Blog::latest()->take(6)->get();
        return view('home', compact('blogs'));
    }

    public function about(){
        return view('about');
    }
    
    public function blogs(){
        $blogs = Blog::latest()->paginate(10);
        return view('blogs', compact('blogs'));
    }
    public function Viewsblogs(){
        $blogs = Blog::latest()->paginate(10);
        return view('admin-view', compact('blogs'));
    }
    
    public function ViewBlogDetail($id){
        $blog = Blog::findOrFail($id);
        return view('admin-view-detail', compact('blog'));
    }
    
    public function detail($id){
        $blog = Blog::findOrFail($id);
        return view('detail', compact('blog'));
    }
}
