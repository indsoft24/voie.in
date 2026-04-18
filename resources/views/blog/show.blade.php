@extends('layouts.app')

@section('title', $blog->title . ' - Blog - Voie')
@section('meta_description', $blog->meta_description ?? $blog->excerpt)

@section('content')

<!-- Blog Post -->
<article class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <header class="mb-8">
            @if($blog->category)
            <span class="inline-block px-3 py-1 text-sm font-semibold text-gray-700 bg-gray-100 rounded-full mb-4">{{ $blog->category }}</span>
            @endif
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4">{{ $blog->title }}</h1>
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>{{ $blog->author->name ?? 'Admin' }}</span>
                </div>
                <span>•</span>
                <span>{{ $blog->published_at->format('F d, Y') }}</span>
                <span>•</span>
                <span>{{ $blog->reading_time }} min read</span>
                <span>•</span>
                <div class="flex items-center space-x-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span>{{ $blog->views }} views</span>
                </div>
            </div>
        </header>

        <!-- Featured Image -->
        @if($blog->featured_image)
        <div class="mb-8 rounded-lg overflow-hidden">
            <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" class="w-full h-auto">
        </div>
        @endif

        <!-- Content -->
        <div class="prose prose-lg max-w-none">
            <div class="text-gray-700 leading-relaxed">
                {!! $blog->content !!}
            </div>
        </div>

        <!-- Tags -->
        @if($blog->tags && count($blog->tags) > 0)
        <div class="mt-8 pt-8 border-t border-gray-200">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm font-semibold text-gray-700">Tags:</span>
                @foreach($blog->tags as $tag)
                <span class="px-3 py-1 text-sm text-gray-700 bg-gray-100 rounded-full">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</article>

<!-- Related Posts -->
@if($relatedBlogs->count() > 0)
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 sm:mb-8">Related Posts</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedBlogs as $relatedBlog)
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 group">
                <a href="{{ route('blog.show', $relatedBlog->slug) }}" class="block">
                    <div class="relative aspect-video bg-gray-200 overflow-hidden">
                        @if($relatedBlog->featured_image)
                            <img src="{{ asset('storage/' . $relatedBlog->featured_image) }}" alt="{{ $relatedBlog->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400"></div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-gray-600 transition">{{ $relatedBlog->title }}</h3>
                        <div class="flex items-center text-sm text-gray-500">
                            <span>{{ $relatedBlog->published_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </a>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Recent Posts -->
@if($recentBlogs->count() > 0)
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 sm:mb-8">Recent Posts</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recentBlogs as $recentBlog)
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 group">
                <a href="{{ route('blog.show', $recentBlog->slug) }}" class="block">
                    <div class="relative aspect-video bg-gray-200 overflow-hidden">
                        @if($recentBlog->featured_image)
                            <img src="{{ asset('storage/' . $recentBlog->featured_image) }}" alt="{{ $recentBlog->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400"></div>
                        @endif
                    </div>
                    <div class="p-6">
                        @if($recentBlog->category)
                        <span class="inline-block px-3 py-1 text-xs font-semibold text-gray-700 bg-gray-100 rounded-full mb-3">{{ $recentBlog->category }}</span>
                        @endif
                        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-gray-600 transition">{{ $recentBlog->title }}</h3>
                        <div class="flex items-center text-sm text-gray-500">
                            <span>{{ $recentBlog->published_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </a>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

