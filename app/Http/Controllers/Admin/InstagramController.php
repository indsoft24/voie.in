<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstagramPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstagramController extends Controller
{
    public function index()
    {
        $posts = InstagramPost::orderBy('sort_order')->latest()->paginate(20);
        return view('admin.instagram.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.instagram.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image_url' => 'required|url',
            'link_url' => 'nullable|url',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        InstagramPost::create($validated);

        return redirect()->route('admin.instagram.index')->with('success', 'Instagram post created successfully!');
    }

    public function edit($id)
    {
        $post = InstagramPost::findOrFail($id);
        return view('admin.instagram.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = InstagramPost::findOrFail($id);

        $validated = $request->validate([
            'image_url' => 'required|url',
            'link_url' => 'nullable|url',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $post->update($validated);

        return redirect()->route('admin.instagram.index')->with('success', 'Instagram post updated successfully!');
    }

    public function destroy($id)
    {
        $post = InstagramPost::findOrFail($id);
        $post->delete();

        return redirect()->route('admin.instagram.index')->with('success', 'Instagram post deleted successfully!');
    }
}

