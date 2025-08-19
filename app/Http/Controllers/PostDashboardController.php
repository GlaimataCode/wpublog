<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostDashboardController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->where('author_id', Auth::user()->id);
        if(request('keyword')){
            $posts->where('title', 'like', '%' . request('keyword') . '%');
        }
        return view('dashboard.index', ['posts' => $posts->paginate(5)->withQueryString()]);
    }

    public function create()
    {
        return view('dashboard.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|unique:posts|min:4|max:255',
            'category_id' => 'required',
            'body' => 'required|min:50',
        ]);

        Post::create([
            'title' => $request->title,
            'author_id' => Auth::User()->id,
            'category_id' =>$request->category_id,
            'slug' => Str::slug($request->title),
            'body' => $request->body
        ]);
        return redirect('/dashboard')->with(['success' => 'Your Post has been Save Successfully!']);
    }

    public function show(Post $post)
    {
       return view('dashboard.show', ['post' => $post]);
    }

    public function edit(Post $post)
    {
        return view('dashboard.edit', ['post' => $post]);
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|min:4|max:255|unique:posts, title' . $post->id,
            'category_id' => 'required',
            'body' => 'required'
        ]);

        $post->update([
            'title' => $request->title,
            'author_id' => Auth::User()->id,
            'category_id' =>$request->category_id,
            'slug' => Str::slug($request->title),
            'body' => $request->body
        ]);

        return redirect('/dashboard')->with(['success' => 'Your Post has been Updated Successfully!']);
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect('/dashboard')->with(['success' => 'Your Post has been Deleted Successfully!']);
    }
}
