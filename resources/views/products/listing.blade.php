@extends('layouts.app')

@section('title', ($currentArea ? $currentArea->name : 'Products') . ' - Voie')

@section('content')

<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $currentArea ? $currentArea->name : 'All Products' }}</h1>
            <p class="text-gray-600">{{ $products->total() }} products</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <!-- Sidebar Filters -->
            <aside class="lg:w-64 flex-shrink-0">
                <!-- Mobile Filter Toggle -->
                <button id="filter-toggle" class="lg:hidden w-full bg-gray-100 text-gray-900 px-4 py-3 rounded-md font-medium mb-4 flex items-center justify-between">
                    <span>Filters</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div id="filter-sidebar" class="bg-white border border-gray-200 rounded-lg p-4 sm:p-6 lg:sticky lg:top-20 hidden lg:block">
                    <h2 class="text-lg font-semibold mb-4">Filters</h2>
                    
                    <!-- Price Range -->
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">Price</h3>
                        <form method="GET" action="{{ route('products.listing', request()->except(['price_min', 'price_max'])) }}">
                            @if($currentArea)
                                <input type="hidden" name="area" value="{{ $currentArea->slug }}">
                            @endif
                            <div class="flex gap-2 mb-2">
                                <input type="number" name="price_min" placeholder="From ₹" value="{{ request('price_min') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                <input type="number" name="price_max" placeholder="To ₹" value="{{ request('price_max') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                            </div>
                            <button type="submit" class="w-full bg-black text-white py-2 rounded-md text-sm font-medium hover:bg-gray-800">Apply</button>
                        </form>
                    </div>

                    <!-- Categories -->
                    @if($categories->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">Product Type</h3>
                        <ul class="space-y-2">
                            @foreach($categories as $category)
                            <li>
                                <a href="{{ route('products.listing', array_merge(request()->all(), ['category' => $category->id])) }}" class="text-sm text-gray-600 hover:text-gray-900">
                                    {{ $category->name }} ({{ $category->products()->where('is_active', true)->count() }})
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Colors -->
                    @if($colors->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">Color</h3>
                        <ul class="space-y-2">
                            @foreach($colors as $color)
                            <li>
                                <a href="{{ route('products.listing', array_merge(request()->all(), ['color' => $color])) }}" class="text-sm text-gray-600 hover:text-gray-900">
                                    {{ $color }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Materials -->
                    @if($materials->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">Material</h3>
                        <ul class="space-y-2">
                            @foreach($materials as $material)
                            <li>
                                <a href="{{ route('products.listing', array_merge(request()->all(), ['material' => $material])) }}" class="text-sm text-gray-600 hover:text-gray-900">
                                    {{ $material }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Clear Filters -->
                    @if(request()->anyFilled(['category', 'color', 'material', 'price_min', 'price_max']))
                    <a href="{{ route('products.listing', $currentArea ? ['area' => $currentArea->slug] : []) }}" class="text-sm text-red-600 hover:text-red-800 font-medium">Clear all filters</a>
                    @endif
                </div>
            </aside>

            <!-- Products Grid -->
            <div class="flex-1">
                <!-- Sort and View Options -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                    <div class="flex items-center gap-2 sm:gap-4 w-full sm:w-auto">
                        <span class="text-sm text-gray-600 whitespace-nowrap">Sort by:</span>
                        <select onchange="window.location.href = this.value" class="w-full sm:w-auto border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900">
                            <option value="{{ route('products.listing', array_merge(request()->except('sort'), ['sort' => 'featured'])) }}" {{ request('sort') == 'featured' || !request('sort') ? 'selected' : '' }}>Featured</option>
                            <option value="{{ route('products.listing', array_merge(request()->except('sort'), ['sort' => 'best_selling'])) }}" {{ request('sort') == 'best_selling' ? 'selected' : '' }}>Best selling</option>
                            <option value="{{ route('products.listing', array_merge(request()->except('sort'), ['sort' => 'name_asc'])) }}" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Alphabetically, A-Z</option>
                            <option value="{{ route('products.listing', array_merge(request()->except('sort'), ['sort' => 'name_desc'])) }}" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Alphabetically, Z-A</option>
                            <option value="{{ route('products.listing', array_merge(request()->except('sort'), ['sort' => 'price_low'])) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price, low to high</option>
                            <option value="{{ route('products.listing', array_merge(request()->except('sort'), ['sort' => 'price_high'])) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price, high to low</option>
                            <option value="{{ route('products.listing', array_merge(request()->except('sort'), ['sort' => 'newest'])) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>Date, new to old</option>
                            <option value="{{ route('products.listing', array_merge(request()->except('sort'), ['sort' => 'oldest'])) }}" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Date, old to new</option>
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 product-card group">
                        <div class="relative aspect-square bg-gray-100">
                            @if($product->images->first())
                                <a href="{{ route('products.show', $product->slug) }}">
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-4 group-hover:scale-105 transition duration-300">
                                </a>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                            @endif
                            @if($product->compare_at_price)
                                <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">Sale</span>
                            @endif
                            @if($product->is_new_arrival)
                                <span class="absolute top-2 right-2 bg-blue-500 text-white text-xs font-semibold px-2 py-1 rounded">New</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-gray-600">{{ $product->name }}</a>
                            </h3>
                            <div class="flex items-center mb-2">
                                <div class="flex text-yellow-400 text-sm">
                                    @for($i = 0; $i < 5; $i++)
                                        <span>{{ $i < floor($product->rating) ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                                @if($product->review_count > 0)
                                    <span class="text-xs text-gray-600 ml-2">{{ number_format($product->rating, 1) }} | ({{ $product->review_count }} Ratings)</span>
                                @endif
                            </div>
                            <div class="flex items-center space-x-2 mb-3">
                                <span class="text-xl font-bold text-gray-900">₹{{ number_format($product->price, 2) }}</span>
                                @if($product->compare_at_price)
                                    <span class="text-sm text-gray-500 line-through">₹{{ number_format($product->compare_at_price, 2) }}</span>
                                    <span class="text-sm text-green-600 font-semibold">{{ $product->discount_percentage }}% Off</span>
                                @endif
                            </div>
                            <a href="{{ route('products.show', $product->slug) }}" class="block w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition text-center">View details</a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
                @else
                <div class="text-center py-12">
                    <p class="text-gray-600 text-lg">No products found.</p>
                    <a href="{{ route('products.listing') }}" class="text-gray-900 font-medium hover:underline mt-4 inline-block">View all products</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Mobile Filter Toggle
    document.getElementById('filter-toggle')?.addEventListener('click', function() {
        const sidebar = document.getElementById('filter-sidebar');
        sidebar.classList.toggle('hidden');
    });
</script>
@endpush

@endsection

