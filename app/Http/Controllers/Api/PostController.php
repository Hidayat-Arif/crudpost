<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        return Post::latest()->get();
    }

public function store(Request $request)
{
    
    $request->validate([
        'title' => 'required',
        'content' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')
            ->store('posts', 'public');
    }

    return Post::create([
        'title' => $request->title,
        'content' => $request->content,
        'image' => $imagePath
    ]);
}


    public function show(Post $post)
    {
        return $post;
    }

    public function update(Request $request, Post $post)
    {
        $post->update($request->all());
        return $post;
    }


public function destroy(Post $post)
{
    if ($post->image) {
        Storage::disk('public')->delete($post->image);
    }

    $post->delete();
    return response()->json(['message' => 'Deleted']);
}

}
