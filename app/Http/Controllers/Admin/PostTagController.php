<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostTag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostTagController extends Controller
{
    public function index()
    {
        $tags = PostTag::orderBy('name')->paginate(30);

        return view('admin.post-tags.index',compact('tags'));
    }

    public function create()
    {
        return view('admin.post-tags.create');
    }

    public function store(Request $request)
    {
        $validated=$request->validate([
            'name'=>['required','max:255'],
            'slug'=>['required','max:255','unique:post_tags']
        ]);

        PostTag::create($validated);

        return redirect()->route('admin.post-tags.index');
    }

    public function edit(PostTag $postTag)
    {
        return view('admin.post-tags.edit',compact('postTag'));
    }

    public function update(Request $request,PostTag $postTag)
    {
        $validated=$request->validate([
            'name'=>['required','max:255'],
            'slug'=>['required','max:255',Rule::unique('post_tags')->ignore($postTag->id)]
        ]);

        $postTag->update($validated);

        return redirect()->route('admin.post-tags.index');
    }

    public function destroy(PostTag $postTag)
    {
        $postTag->posts()->detach();
        $postTag->delete();

        return back();
    }
}
