<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->where('author_id', Auth::user()->id);
        if(request('keyword')){
            $posts->where('title', 'like', '%' . request('keyword') . '%');
        }
        return view('dashboard.index', ['posts' => $posts->paginate(5)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validate
        $request->validate([
            'title' => 'required|unique:posts|min:4|max:255',
            'category_id' => 'required',
            'body' => 'required'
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

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
       return view('dashboard.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // $post = Post::where('slug', $post)->firstOrFail();
        // // if($post->author_id !== Auth::user()->id){
        //     abort(403);
        // }
        // $post->delete();
        // return redirect('/dashboard')->with(['success' => 'Your Post has been Deleted Successfully!']);
        $post->delete();
        return redirect('/dashboard')->with(['success' => 'Your Post has been Deleted Successfully!']);
    }
}
