<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostImageController extends Controller
{
    public function store(Request $request,Post $post)
    {
        $request->validate([
            'image'=>['required','image','max:2048'],
            'alt'=>['nullable','string']
        ]);

        $path=$request->file('image')->store('posts','public');

        $post->images()->create([
            'image_path'=>basename($path),
            'alt'=>$request->alt,
            'sort_order'=>$post->images()->max('sort_order')+1
        ]);

        return back();
    }

    public function update(Request $request,Post $post,PostImage $image)
    {
        abort_if($image->post_id !== $post->id,404);

        $image->update($request->validate([
            'alt'=>['nullable','string'],
            'sort_order'=>['integer']
        ]));

        return back();
    }

    public function destroy(Post $post,PostImage $image)
    {
        abort_if($image->post_id !== $post->id,404);

        Storage::disk('public')->delete('posts/'.$image->image_path);

        $image->delete();

        return back();
    }
}
