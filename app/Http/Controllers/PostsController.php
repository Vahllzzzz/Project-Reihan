<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Support\Facades\File;
use FFI;

class PostsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();

        return view('post.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
        [
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:255',
        ],
    [
        'title.required' => "Title tidak boleh kosong!",
        'content.required' => "Content tidak boleh kosong!"
    ]);
        $posts = new Post;
        $posts->title = $request->title;
        $posts->content = $request->content;
        
        if($request->hasFile('cover')){
            $img = $request->file('cover');
            $name = rand(1000, 9999) . $img->getClientOriginalExtension();
            $img->move('images/post', $name);
            $posts->cover = $name;
        }

        $posts->save();

        session()->flash('success', 'Data berhasil ditambahkan.');
        return redirect()->route('post.index');
    }
    public function store2(StoreUserRequest $request)
    {
        // The incoming request is valid...

        // Retrieve the validated input data...
        $validated = $request->validated();
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $posts = Post::findOrFail($id);
        return view('post.show', compact('posts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $posts = Post::findOrFail($id);
        return view('post.edit', compact('posts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $posts = Post::findOrFail($id);
        $posts->title = $request->title;
        $posts->content = $request->content;

        if($request->hasFile('cover')){
            $img = $request->file('cover');
            $name = rand(1000, 9999) . $img->getClientOriginalExtension();
            $img->move('images/post', $name);
            $posts->cover = $name;
        }

        $posts->save();

        session()->flash('success', 'Data berhasil diupdate.');
        return redirect()->route('post.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $posts = Post::findOrFail($id);

        if($posts->cover){
            $filePath = public_path().'/images/post/'.$posts->cover;
            if(file_exists($filePath)){
                File::delete($filePath);
        }

        $posts->delete();
        return redirect()->route('post.index')->with('success', 'Data berhasil dihapus.');
        }
    }
}
