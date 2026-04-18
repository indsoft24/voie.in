@extends('layouts.admin')

@section('title', 'Edit Instagram Post - Admin')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Edit Instagram Post</h1>

        <form action="{{ route('admin.instagram.update', $post->id) }}" method="POST" class="bg-white rounded-lg shadow p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Image URL *</label>
                    @if($post->image_url)
                        <div class="mb-2">
                            <img src="{{ $post->image_url }}" alt="Instagram Post" class="w-32 h-32 object-cover rounded border border-gray-300" onerror="this.src='https://via.placeholder.com/300x300?text=Image+Not+Found'">
                            <p class="text-xs text-gray-500 mt-1">Current image</p>
                        </div>
                    @endif
                    <input type="url" name="image_url" value="{{ old('image_url', $post->image_url) }}" required placeholder="https://example.com/image.jpg" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                    @error('image_url') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Link URL</label>
                    <input type="url" name="link_url" value="{{ old('link_url', $post->link_url) }}" placeholder="https://instagram.com/p/..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $post->sort_order) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                    </div>

                    <div class="flex items-center pt-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $post->is_active) ? 'checked' : '' }} class="mr-2">
                            <span>Active</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex space-x-4">
                <button type="submit" class="bg-black text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800">Update Post</button>
                <a href="{{ route('admin.instagram.index') }}" class="bg-gray-200 text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-300">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

