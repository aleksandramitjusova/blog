<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('posts')->orderBy('name')->paginate(16);
        return view('tags.index', compact('tags'));
    }

    public function create()
    {
        return view('tags.create');
    }

    public function store(StoreTagRequest $request)
    {
        $tag = new Tag();
        $tag->name = $request->validated('name');
        $tag->save();

        return redirect()->route('tags.index')->with('status', __('Tag created.'));
    }

    public function show(Tag $tag)
    {
        $tag->loadCount('posts');
        return view('tags.show', compact('tag'));
    }

    public function edit(Tag $tag)
    {
        return view('tags.edit', compact('tag'));
    }

    public function update(UpdateTagRequest $request, Tag $tag)
    {
        $tag->name = $request->validated('name');
        $tag->save();

        return redirect()->route('tags.index')->with('status', __('Tag updated.'));
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()->route('tags.index')->with('status', __('Tag deleted.'));
    }
}
