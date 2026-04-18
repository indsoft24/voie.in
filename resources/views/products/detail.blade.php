@extends('layouts.app')

@section('title', $product->name . ' - Voie')

@section('content')

<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <!-- Breadcrumb -->
        <nav class="mb-4 sm:mb-6 text-xs sm:text-sm">
            <ol class="flex items-center space-x-2 text-gray-600 flex-wrap">
                <li><a href="{{ route('home') }}" class="hover:text-gray-900 transition">Home</a></li>
                <li>/</li>
                @if($product->area)
                    <li><a href="{{ route('products.listing', ['area' => $product->area->slug]) }}" class="hover:text-gray-900 transition">{{ $product->area->name }}</a></li>
                    <li>/</li>
                @endif
                <li class="text-gray-900 line-clamp-1">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-12 mb-8 lg:mb-12">
            <!-- Product Images Gallery -->
            <div>
                @if($product->images->count() > 0)
                    <!-- Main Image -->
                    <div class="mb-4 rounded-lg overflow-hidden bg-gray-50">
                        <img id="mainImage" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-auto rounded-lg cursor-zoom-in" onclick="openImageModal(this.src)">
                    </div>
                    <!-- Thumbnail Gallery -->
                    @if($product->images->count() > 1)
                    <div class="grid grid-cols-4 sm:grid-cols-6 gap-2 sm:gap-4">
                        @foreach($product->images as $index => $image)
                        <button onclick="changeImage('{{ asset('storage/' . $image->image_path) }}')" class="border-2 {{ $index === 0 ? 'border-gray-900' : 'border-transparent' }} hover:border-gray-900 rounded-lg overflow-hidden transition">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover aspect-square">
                        </button>
                        @endforeach
                    </div>
                    @endif
                @else
                    <div class="w-full h-96 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">No Image Available</div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="lg:sticky lg:top-20">
                @if($product->compare_at_price)
                    <span class="inline-block bg-red-500 text-white text-xs font-semibold px-3 py-1 rounded mb-4">Sale</span>
                @endif
                
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 mb-3">{{ $product->name }}</h1>
                
                <!-- Rating -->
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400 mr-2 text-sm sm:text-base">
                        @for($i = 0; $i < 5; $i++)
                            <span>{{ $i < floor($product->rating) ? '★' : '☆' }}</span>
                        @endfor
                    </div>
                    <span class="text-sm text-gray-600">{{ number_format($product->rating, 1) }} | ({{ $product->review_count }} Ratings)</span>
                </div>

                <!-- Price -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <div class="flex flex-wrap items-baseline gap-2 sm:gap-4 mb-2">
                        <span class="text-3xl sm:text-4xl font-bold text-gray-900">₹{{ number_format($product->price, 2) }}</span>
                        @if($product->compare_at_price)
                            <span class="text-xl sm:text-2xl text-gray-500 line-through">₹{{ number_format($product->compare_at_price, 2) }}</span>
                            <span class="text-lg sm:text-xl text-green-600 font-semibold">{{ $product->discount_percentage }}% Off</span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-600">MRP (Inclusive of all Taxes)</p>
                    @if($product->compare_at_price)
                        <p class="text-sm text-green-600 mt-1">You save ₹{{ number_format($product->compare_at_price - $product->price, 2) }}</p>
                    @endif
                </div>

                <!-- Trust Badges -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium text-gray-700">30 Days Return & Exchange</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium text-gray-700">100% Damage Free Delivery</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium text-gray-700">Upto 10 Years Warranty</span>
                    </div>
                </div>

                <!-- Stock Status -->
                <div class="mb-6">
                    @if($product->stock_quantity > 0)
                        <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-md text-sm font-medium">In Stock</span>
                    @else
                        <span class="inline-block bg-red-100 text-red-800 px-4 py-2 rounded-md text-sm font-medium">Out of Stock</span>
                        <p class="text-sm text-gray-600 mt-2">This item is backordered and will ship as soon as it is back in stock.</p>
                    @endif
                </div>

                <!-- SKU -->
                @if($product->sku)
                <div class="mb-6">
                    <div class="flex items-center space-x-4">
                        <span class="text-sm font-medium text-gray-700">SKU:</span>
                        <span class="text-sm text-gray-600 font-mono">{{ $product->sku }}</span>
                    </div>
                </div>
                @endif

                <!-- Quantity and Add to Cart -->
                <form action="{{ route('cart.add') }}" method="POST" class="mb-6">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-4">
                        <label class="font-medium text-gray-700 whitespace-nowrap">Quantity:</label>
                        <div class="flex items-center border border-gray-300 rounded-md">
                            <button type="button" onclick="decreaseQty()" class="px-3 py-2 text-gray-600 hover:text-gray-900">-</button>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="w-20 px-3 py-2 border-0 text-center focus:outline-none focus:ring-0">
                            <button type="button" onclick="increaseQty()" class="px-3 py-2 text-gray-600 hover:text-gray-900">+</button>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-black text-white py-4 rounded-md font-semibold hover:bg-gray-800 transition text-base sm:text-lg transform hover:scale-105 mb-3" {{ $product->stock_quantity == 0 ? 'disabled' : '' }}>
                        Add to cart
                    </button>
                    <button type="button" class="w-full bg-gray-200 text-gray-900 py-4 rounded-md font-semibold hover:bg-gray-300 transition text-base sm:text-lg" {{ $product->stock_quantity == 0 ? 'disabled' : '' }}>
                        Buy It Now
                    </button>
                </form>

                <!-- Promo Code -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-gray-700 mb-2"><strong>Flat 3% OFF</strong> on all prepaid orders - Use code <strong>VOIE3</strong></p>
                    <p class="text-sm text-gray-700"><strong>Flat 6% OFF</strong> on prepaid orders above Rs 30,000 - Use code <strong>VOIE6</strong></p>
                </div>

                <!-- Product Attributes -->
                @if($product->model || $product->material || $product->color || $product->size)
                <div class="mb-6 space-y-2 border-t border-gray-200 pt-6">
                    <h3 class="font-semibold text-gray-900 mb-3">Product Details</h3>
                    @if($product->model)
                        <div class="flex">
                            <span class="font-medium text-gray-700 w-32">Model:</span>
                            <span class="text-gray-600">{{ $product->model }}</span>
                        </div>
                    @endif
                    @if($product->material)
                        <div class="flex">
                            <span class="font-medium text-gray-700 w-32">Material:</span>
                            <span class="text-gray-600">{{ $product->material }}</span>
                        </div>
                    @endif
                    @if($product->color)
                        <div class="flex">
                            <span class="font-medium text-gray-700 w-32">Color:</span>
                            <span class="text-gray-600">{{ $product->color }}</span>
                        </div>
                    @endif
                    @if($product->size)
                        <div class="flex">
                            <span class="font-medium text-gray-700 w-32">Size:</span>
                            <span class="text-gray-600">{{ $product->size }}</span>
                        </div>
                    @endif
                    @if($product->installation_type)
                        <div class="flex">
                            <span class="font-medium text-gray-700 w-32">Installation:</span>
                            <span class="text-gray-600">{{ $product->installation_type }}</span>
                        </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <!-- Product Details Tabs -->
        <div class="border-t border-gray-200 pt-8">
            <div class="flex flex-wrap space-x-4 sm:space-x-8 mb-6 border-b border-gray-200">
                <button onclick="showTab('description')" id="tab-description" class="tab-button font-medium text-gray-900 border-b-2 border-gray-900 pb-3 px-2">Description</button>
                <button onclick="showTab('specifications')" id="tab-specifications" class="tab-button font-medium text-gray-600 pb-3 px-2 hover:text-gray-900 transition">Specifications</button>
                <button onclick="showTab('package')" id="tab-package" class="tab-button font-medium text-gray-600 pb-3 px-2 hover:text-gray-900 transition">Package Contents</button>
                @if($product->faqs)
                    <button onclick="showTab('faqs')" id="tab-faqs" class="tab-button font-medium text-gray-600 pb-3 px-2 hover:text-gray-900 transition">FAQs</button>
                @endif
                <button onclick="showTab('warranty')" id="tab-warranty" class="tab-button font-medium text-gray-600 pb-3 px-2 hover:text-gray-900 transition">Warranty & Returns</button>
            </div>

            <div id="content-description" class="tab-content py-6">
                <div class="prose max-w-none">
                    @if($product->description)
                        {!! nl2br(e($product->description)) !!}
                    @else
                        <p class="text-gray-600">No description available.</p>
                    @endif
                </div>
            </div>

            <div id="content-specifications" class="tab-content hidden py-6">
                <div class="prose max-w-none">
                    @if($product->specifications)
                        {!! nl2br(e($product->specifications)) !!}
                    @else
                        <p class="text-gray-600">No specifications available.</p>
                    @endif
                </div>
            </div>

            <div id="content-package" class="tab-content hidden py-6">
                <div class="prose max-w-none">
                    @if($product->package_contents)
                        {!! nl2br(e($product->package_contents)) !!}
                    @else
                        <p class="text-gray-600">No package contents listed.</p>
                    @endif
                </div>
            </div>

            @if($product->faqs)
            <div id="content-faqs" class="tab-content hidden py-6">
                <div class="space-y-6">
                    {!! $product->faqs !!}
                </div>
            </div>
            @endif

            <div id="content-warranty" class="tab-content hidden py-6">
                <div class="space-y-6">
                    @if($product->warranty_info)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Warranty</h3>
                            <div class="prose max-w-none">
                                {!! nl2br(e($product->warranty_info)) !!}
                            </div>
                            @if($product->warranty_period)
                                <p class="mt-2 text-gray-700"><strong>Warranty Period:</strong> {{ $product->warranty_period }}</p>
                            @endif
                        </div>
                    @endif
                    @if($product->return_policy)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Return & Exchange</h3>
                            <div class="prose max-w-none">
                                {!! nl2br(e($product->return_policy)) !!}
                            </div>
                        </div>
                    @endif
                    @if($product->country_of_origin)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Country of Origin</h3>
                            <p class="text-gray-700">{{ $product->country_of_origin }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customer Reviews Section -->
        <div class="border-t border-gray-200 pt-8 mt-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Customer Reviews</h2>
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="flex items-center mb-2">
                            <span class="text-3xl font-bold text-gray-900 mr-2">{{ number_format($product->rating, 1) }}</span>
                            <div class="flex text-yellow-400 text-lg">
                                @for($i = 0; $i < 5; $i++)
                                    <span>{{ $i < floor($product->rating) ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-gray-600">Based on {{ $product->review_count }} reviews</p>
                    </div>
                    <button class="bg-black text-white px-6 py-2 rounded-md font-medium hover:bg-gray-800 transition">Write a review</button>
                </div>
                <!-- Review distribution would go here -->
            </div>
            <!-- Sample reviews would be displayed here -->
            <div class="text-center py-8 text-gray-600">
                <p>No reviews yet. Be the first to review this product!</p>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-12 lg:mt-16 border-t border-gray-200 pt-8">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-4 sm:mb-6">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach($relatedProducts as $related)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 product-card">
                    <div class="relative aspect-square bg-gray-100">
                        @if($related->images->first())
                            <a href="{{ route('products.show', $related->slug) }}">
                                <img src="{{ asset('storage/' . $related->images->first()->image_path) }}" alt="{{ $related->name }}" class="w-full h-full object-contain p-4">
                            </a>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                            <a href="{{ route('products.show', $related->slug) }}" class="hover:text-gray-600 transition">{{ $related->name }}</a>
                        </h3>
                        <div class="flex items-center space-x-2">
                            <span class="text-xl font-bold text-gray-900">₹{{ number_format($related->price, 2) }}</span>
                            @if($related->compare_at_price)
                                <span class="text-sm text-gray-500 line-through">₹{{ number_format($related->compare_at_price, 2) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden items-center justify-center p-4" onclick="closeImageModal()">
    <button class="absolute top-4 right-4 text-white text-4xl hover:text-gray-300">&times;</button>
    <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain">
</div>

@push('scripts')
<script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
        // Update active thumbnail
        document.querySelectorAll('button[onclick^="changeImage"]').forEach(btn => {
            btn.classList.remove('border-gray-900');
            btn.classList.add('border-transparent');
        });
        event.target.closest('button').classList.remove('border-transparent');
        event.target.closest('button').classList.add('border-gray-900');
    }

    function increaseQty() {
        const qtyInput = document.getElementById('quantity');
        const max = parseInt(qtyInput.getAttribute('max'));
        const current = parseInt(qtyInput.value);
        if (current < max) {
            qtyInput.value = current + 1;
        }
    }

    function decreaseQty() {
        const qtyInput = document.getElementById('quantity');
        const current = parseInt(qtyInput.value);
        if (current > 1) {
            qtyInput.value = current - 1;
        }
    }

    function openImageModal(src) {
        document.getElementById('modalImage').src = src;
        document.getElementById('imageModal').classList.remove('hidden');
        document.getElementById('imageModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.getElementById('imageModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    function showTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('text-gray-900', 'border-b-2', 'border-gray-900');
            button.classList.add('text-gray-600');
        });

        // Show selected tab
        document.getElementById('content-' + tabName).classList.remove('hidden');
        const button = document.getElementById('tab-' + tabName);
        button.classList.remove('text-gray-600');
        button.classList.add('text-gray-900', 'border-b-2', 'border-gray-900');
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
</script>
@endpush

@endsection
