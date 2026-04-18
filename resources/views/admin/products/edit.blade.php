@extends('layouts.admin')

@section('title', 'Edit Product - Admin')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Edit Product</h1>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
                <h3 class="font-semibold mb-2">Please fix the following errors:</h3>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Basic Info -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Basic Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                            @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                            @error('sku') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price *</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                            @error('price') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Compare at Price</label>
                            <input type="number" step="0.01" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                            @error('compare_at_price') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stock Quantity *</label>
                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                            @error('stock_quantity') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Area</label>
                            <select name="area_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                                <option value="">Select Area</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}" {{ old('area_id', $product->area_id) == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Video URL -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Product Video</h2>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Video URL</label>
                            <input type="url" name="video_url" value="{{ old('video_url', $product->video_url) }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                            <p class="text-xs text-gray-500 mt-1">Enter YouTube or Vimeo video URL. This will be used in the Watch & Shop section.</p>
                            @error('video_url') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            @if($product->video_url)
                                <div class="mt-2">
                                    <a href="{{ $product->video_url }}" target="_blank" class="text-blue-600 hover:underline text-sm">View current video →</a>
                                </div>
                            @endif
                        </div>
                </div>

                <!-- Description -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Description</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                            <textarea name="short_description" id="short_description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">{{ old('short_description', $product->short_description) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Full Description</label>
                            <div id="description" class="bg-white border border-gray-300 rounded-md min-h-[300px]"></div>
                            <textarea name="description" id="description_hidden" style="display:none;">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Attributes -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Attributes</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Material</label>
                            <input type="text" name="material" value="{{ old('material', $product->material) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                            <input type="text" name="color" value="{{ old('color', $product->color) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Size</label>
                            <input type="text" name="size" value="{{ old('size', $product->size) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Model</label>
                            <input type="text" name="model" value="{{ old('model', $product->model) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Installation Type</label>
                            <select name="installation_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                                <option value="">Select Installation Type</option>
                                <option value="Floor Mount" {{ old('installation_type', $product->installation_type) == 'Floor Mount' ? 'selected' : '' }}>Floor Mount</option>
                                <option value="Wall Mount" {{ old('installation_type', $product->installation_type) == 'Wall Mount' ? 'selected' : '' }}>Wall Mount</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Additional Details -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Additional Details</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Features</label>
                            <textarea name="features" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">{{ old('features', $product->features) }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">List key features, one per line</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Specifications</label>
                            <textarea name="specifications" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">{{ old('specifications', $product->specifications) }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Technical specifications and details</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Package Contents</label>
                            <textarea name="package_contents" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">{{ old('package_contents', $product->package_contents) }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">What's included in the package</p>
                        </div>
                    </div>
                </div>

                <!-- FAQs -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">FAQs</h2>
                    <p class="text-sm text-gray-600 mb-2">Use the editor below to format your FAQs with questions and answers.</p>
                    <div id="faqs" class="bg-white border border-gray-300 rounded-md min-h-[250px]"></div>
                    <textarea name="faqs" id="faqs_hidden" style="display:none;">{{ old('faqs', $product->faqs) }}</textarea>
                </div>

                <!-- Warranty & Returns -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Warranty & Returns</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Warranty Information</label>
                            <textarea name="warranty_info" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">{{ old('warranty_info', $product->warranty_info) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Warranty Period</label>
                            <input type="text" name="warranty_period" value="{{ old('warranty_period', $product->warranty_period) }}" placeholder="e.g., 1 year, 10 years" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Return Policy</label>
                            <textarea name="return_policy" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">{{ old('return_policy', $product->return_policy) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Country of Origin</label>
                            <input type="text" name="country_of_origin" value="{{ old('country_of_origin', $product->country_of_origin) }}" placeholder="e.g., Made in India" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                        </div>
                    </div>
                </div>

                <!-- Images -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Product Images</h2>
                    @if($product->images->count() > 0)
                    <div class="mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">Current Images:</p>
                        <div class="grid grid-cols-4 gap-4">
                            @foreach($product->images as $image)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Product Image" class="w-full h-24 object-cover rounded border border-gray-300">
                                @if($image->is_primary)
                                    <span class="absolute top-1 left-1 bg-green-500 text-white text-xs px-1 rounded">Primary</span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <label class="block text-sm font-medium text-gray-700 mb-2">Add New Images</label>
                    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                    <p class="text-sm text-gray-500 mt-2">You can select multiple images. First image will be set as primary.</p>
                    @error('images.*') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    @if($errors->has('images'))
                        <p class="text-red-600 text-sm mt-1">{{ $errors->first('images') }}</p>
                    @endif
                </div>

                <!-- Flags -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Product Flags</h2>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="mr-2">
                            <span>Featured Product</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }} class="mr-2">
                            <span>New Arrival</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="mr-2">
                            <span>Best Seller</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="mr-2">
                            <span>Active</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex space-x-4">
                <button type="submit" class="bg-black text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800">Update Product</button>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-200 text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-300">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-container {
        min-height: 200px;
    }
    .ql-editor {
        min-height: 200px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    // Initialize Quill for Description
    var descriptionEditor = new Quill('#description', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link', 'image'],
                [{ 'color': [] }, { 'background': [] }],
                ['clean']
            ]
        },
        placeholder: 'Enter product description...'
    });

    // Set existing content
    var descriptionContent = document.getElementById('description_hidden').value;
    if (descriptionContent) {
        descriptionEditor.root.innerHTML = descriptionContent;
    }

    // Initialize Quill for FAQs
    var faqsEditor = new Quill('#faqs', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link'],
                [{ 'color': [] }],
                ['clean']
            ]
        },
        placeholder: 'Enter FAQs...'
    });

    // Set existing content
    var faqsContent = document.getElementById('faqs_hidden').value;
    if (faqsContent) {
        faqsEditor.root.innerHTML = faqsContent;
    }

    // Update hidden textarea values before form submission
    document.querySelector('form').addEventListener('submit', function(e) {
        var descriptionTextarea = document.getElementById('description_hidden');
        var faqsTextarea = document.getElementById('faqs_hidden');
        
        descriptionTextarea.value = descriptionEditor.root.innerHTML;
        faqsTextarea.value = faqsEditor.root.innerHTML;
    });
</script>
@endpush

@endsection
