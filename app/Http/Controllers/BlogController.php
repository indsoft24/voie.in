<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::published()->with('author')->latest('published_at');

        // Category filter
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $blogs = $query->paginate(9);
        
        // Get all categories for filter
        $categories = Blog::published()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        // Featured blogs
        $featuredBlogs = Blog::published()
            ->featured()
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('blog.index', compact('blogs', 'categories', 'featuredBlogs'));
    }

    public function show($slug)
    {
        $blog = Blog::published()
            ->where('slug', $slug)
            ->with('author')
            ->firstOrFail();

        // Increment views
        $blog->incrementViews();

        // Related blogs (same category, excluding current)
        $relatedBlogs = Blog::published()
            ->where('category', $blog->category)
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        // Recent blogs
        $recentBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->limit(5)
            ->get();

        return view('blog.show', compact('blog', 'relatedBlogs', 'recentBlogs'));
    }
}
