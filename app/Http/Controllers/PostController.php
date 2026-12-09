<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Cloudinary\Cloudinary;


class PostController extends Controller
{
     public function index(){
        $totalBlogs = BLog::count();
        return view('dashboard', compact('totalBlogs'));
    }
    
    public function create(){
        return view('create');
    }
    
    public function action(){
        return view('action');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:225',
            'thumb' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category' => ['required',Rule::in([
                'technology',
                'sport',
                'entertainment',
                'comedy',
            ]),
        ],
            'desc' => 'required|string|max:65535',
            'content' => 'required|string',
        ]);
        
        $cloudinary = new Cloudinary();
        $result = $cloudinary->uploadApi()->upload(
            $request->file('thumb')->getRealPath(),
            [
                'folder'=>'vendspot'
            ]
        );
        $validated['thumb'] = $result['secure_url'];
        $validated['public_id'] = $result['public_id'];
        $validated['user_id'] = auth()->id();
        Blog::create($validated);
        return redirect('/dashboard/create')->with('success','successfully created article');
    }

    public function view(){
        $blogs = Blog::latest()->paginate(10);
        return view('action', compact('blogs'));
    }

    public function edit($id){
        $blog = Blog::findOrFail($id);
        return view('edit', compact('blog'));
    }

    public function update(Request $request, $id){
        $blog = Blog::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'thumb' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            
            'category' => 'required',
            'desc' => 'required',
            'content' => 'required',
        ]);

        if($request->hasFile('thumb')){
            $cloudinary = new Cloudinary();

            $oldPublicId = $blog->public_id;

            $result = $cloudinary->uploadApi()->upload(
                $request->file('thumb')->getRealPath(),
                [
                    'folder' => 'vendspot',
                ]
            );
            $validated['thumb'] = $result['secure_url'];
            $validated['public_id'] = $result['public_id'];
            $validated['user_id'] = auth()->id();
            $blog->update($validated);

            if($oldPublicId){
                $cloudinary->uploadApi()->destroy(
                    $oldPublicId,
                    [
                        'invalidate' => true,
                    ]
                );
            }
        }else{
            $blog -> update($validated);
        }
        return redirect('/dashboard/action')->with('success','successfully update article');
    }
    public function delete($id){
        $blog = Blog::findOrFail($id);

        $cloudinary = new Cloudinary();

        if ($blog->public_id) {
        $cloudinary->uploadApi()->destroy(
            $blog->public_id,
            [
                'invalidate' => true,
            ]
        );
    }
        $blog->delete();
        return redirect('/dashboard/action')->with('success','successfully delete article');
    }
}
