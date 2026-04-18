@extends('layouts.app')


@section('title', 'Voie - Online Store for Kitchen and Bathroom Fittings')

@section('content')
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

<style>
.heroSwiper{
    width:100%;
    height:100%;
}

.heroSwiper .swiper-slide{
    display:flex;
}

.heroSwiper .swiper-slide img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* Desktop */
.hero-section{
    height:400px;
}

/* Tablet */
@media (max-width:1024px){
    .hero-section{
        height:300px;
    }
}

/* Mobile */
@media (max-width:640px){
    .hero-section{
        height:200px;
    }
}
</style>


<!-- Hero Section -->
<section class="hero-section relative overflow-hidden">

    <div class="swiper heroSwiper absolute inset-0 w-full h-full">
        <div class="swiper-wrapper">

            <div class="swiper-slide">
                <img src="{{ asset('images/slider1.jpeg') }}">
            </div>

            <div class="swiper-slide">
                <img src="{{ asset('images/slider2.jpeg') }}">
            </div>

            <div class="swiper-slide">
                <img src="{{ asset('images/slider3.jpeg') }}">
            </div>

        </div>
    </div>
    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/50"></div>

    <!-- Content -->
    <div class="relative z-10 h-full flex items-center justify-center text-center text-white">
        <div>
            <h2 class="text-5xl font-bold mb-4">
                India's Biggest Digital Brand
            </h2>
            <p class="text-xl">
                in Kitchen & Bathroom Fittings
            </p>
        </div>
    </div>

</section><!-- Trust Badges Section -->
<section class="py-6 sm:py-8 bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="flex items-center space-x-3">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-900">Damage-Free Delivery</h3>
                    <p class="text-xs text-gray-600">Your order, our responsibility—delivered safe & sound!</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-900">Returns & Exchanges</h3>
                    <p class="text-xs text-gray-600">Shop with confidence—return or exchange within 30 days!</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-900">Best-in-Class Warranty</h3>
                    <p class="text-xs text-gray-600">Enjoy peace of mind with up to 10 years of assured protection!</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-900">Installation Service</h3>
                    <p class="text-xs text-gray-600">Find your perfect fit & leave the installation to our experts.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Watch & Shop Section (Instagram Stories Style) -->
<section class="py-12 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 sm:mb-8">Watch & Shop</h2>
        
        <div class="flex overflow-x-auto pb-6 -mx-4 px-4 space-x-4 scrollbar-hide snap-x snap-mandatory" style="scrollbar-width: none; -ms-overflow-style: none;">
            @php
                // Filter products that have video_url
                $watchProducts = $bestSellers->filter(function($product) {
                    return !empty($product->video_url);
                })->take(5);
            @endphp
            @if($watchProducts->count() > 0)
                @foreach($watchProducts as $index => $product)
                <div class="flex-none w-[270px] h-[480px] relative rounded-lg overflow-hidden snap-center group shadow-lg cursor-pointer bg-gray-900 border border-gray-100" onclick="openVideoModal('{{ $product->slug }}', '{{ $product->name }}', '{{ $product->video_url }}')">
                    <!-- Voie Logo Overlay -->
                    <div class="absolute top-4 right-4 z-20">
                        <span class="text-white font-bold text-xl drop-shadow-md">Voie</span>
                        <div class="absolute -top-1 -right-2 text-[8px] text-white">®</div>
                    </div>

                    @php
                        // Convert YouTube/Vimeo URL to embed format
                        $embedUrl = '';
                        $videoUrl = trim($product->video_url);
                        
                        if (!empty($videoUrl)) {
                            // YouTube watch URL: https://www.youtube.com/watch?v=VIDEO_ID
                            if (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', $videoUrl, $matches)) {
                                $videoId = $matches[1];
                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId . '?autoplay=1&mute=1&loop=1&playlist=' . $videoId . '&controls=0&rel=0&showinfo=0&modestbranding=1&playsinline=1';
                            }
                            // YouTube short URL: https://youtu.be/VIDEO_ID
                            elseif (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $videoUrl, $matches)) {
                                $videoId = $matches[1];
                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId . '?autoplay=1&mute=1&loop=1&playlist=' . $videoId . '&controls=0&rel=0&showinfo=0&modestbranding=1&playsinline=1';
                            }
                            // YouTube embed URL: https://www.youtube.com/embed/VIDEO_ID
                            elseif (preg_match('/youtube\.com\/embed\/([a-zA-Z0-9_-]+)/', $videoUrl, $matches)) {
                                $videoId = $matches[1];
                                $embedUrl = $videoUrl . (strpos($videoUrl, '?') !== false ? '&' : '?') . 'autoplay=1&mute=1&loop=1&playlist=' . $videoId . '&controls=0&rel=0&showinfo=0&modestbranding=1&playsinline=1';
                            }
                            // Vimeo URL: https://vimeo.com/VIDEO_ID
                            elseif (preg_match('/vimeo\.com\/(\d+)/', $videoUrl, $matches)) {
                                $videoId = $matches[1];
                                $embedUrl = 'https://player.vimeo.com/video/' . $videoId . '?autoplay=1&loop=1&muted=1&background=1';
                            }
                            // Vimeo player URL: https://player.vimeo.com/video/VIDEO_ID
                            elseif (preg_match('/player\.vimeo\.com\/video\/(\d+)/', $videoUrl, $matches)) {
                                $videoId = $matches[1];
                                $embedUrl = 'https://player.vimeo.com/video/' . $videoId . '?autoplay=1&loop=1&muted=1&background=1';
                            }
                        }
                    @endphp
                    
                    @if(!empty($embedUrl))
                        <iframe 
                            class="w-full h-full absolute inset-0 z-0" 
                            src="{{ $embedUrl }}" 
                            title="{{ $product->name }}" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen
                            style="width: 100%; height: 100%; object-fit: cover;">
                        </iframe>
                    @else
                        @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105 opacity-95 group-hover:opacity-100">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-700 to-gray-900"></div>
                        @endif
                    @endif
                
                <!-- Play Icon -->
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 z-10">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md border border-white/30 rounded-full flex items-center justify-center hover:scale-110 transition">
                        <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>

                <!-- Overlay -->
                <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black via-black/50 to-transparent pointer-events-none"></div>
                
                <a href="{{ route('products.show', $product->slug) }}" class="absolute bottom-4 left-3 right-3 flex items-center space-x-3 pointer-events-auto p-2 rounded-lg transition">
                    <div class="bg-white p-1 rounded-sm w-12 h-12 flex-shrink-0 flex items-center justify-center">
                        @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                        @else
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        @endif
                    </div>
                    <div class="text-white flex flex-col justify-center">
                        <p class="text-sm font-semibold line-clamp-2 leading-tight drop-shadow-sm">{{ $product->name }}</p>
                        <p class="text-xs mt-1">
                            <span class="font-bold">₹{{ number_format($product->price, 0) }}</span>
                            @if($product->compare_at_price)
                                <span class="line-through opacity-70 ml-1">₹{{ number_format($product->compare_at_price, 0) }}</span>
                            @endif
                        </p>
                    </div>
                </a>
            </div>
            @endforeach
            @else
            <div class="w-full text-center py-12">
                <p class="text-gray-500 text-lg">No videos available at the moment. Check back soon!</p>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Shop By Area Section -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 sm:mb-8 text-center">
            Shop By Area
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @foreach($areas as $area)
            <a href="{{ route('products.area', $area->slug) }}" 
               class="group cursor-pointer product-card">
                
                <div class="relative rounded-lg overflow-hidden aspect-[4/3] 
                            hover:shadow-xl transition-all duration-300">
                    
                    <img src="{{ $area->banner_image ? asset('storage/' . $area->banner_image) : asset('images/toilet_area_banner_1767675402356.png') }}" 
                         alt="{{ $area->name }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500 image-zoom">

                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent"></div>

                    <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6">
                        <h3 class="text-xl sm:text-2xl font-bold text-white mb-1">
                            {{ $area->name }}
                        </h3>
                        <p class="text-white/90 text-xs sm:text-sm mt-1">
                            Explore Collection →
                        </p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Best Sellers Section -->
<section class="py-12 sm:py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4 sm:mb-0">Best Sellers</h2>
            <a href="{{ route('products.listing', ['sort' => 'featured']) }}" class="text-gray-900 font-medium hover:underline transition">View All →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach($bestSellers as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 product-card group">
                <div class="relative aspect-square bg-gray-100">
                    @if($product->images->first())
                        <a href="{{ route('products.show', $product->slug) }}">
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-4 group-hover:scale-105 transition duration-300 image-zoom">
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
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        <a href="{{ route('products.show', $product->slug) }}" class="hover:text-gray-600 transition">{{ $product->name }}</a>
                    </h3>
                    <div class="flex items-center mb-2">
                        <div class="flex text-yellow-400 text-xs sm:text-sm">
                            @for($i = 0; $i < 5; $i++)
                                <span>{{ $i < floor($product->rating) ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                        <span class="text-xs sm:text-sm text-gray-600 ml-2">{{ number_format($product->rating, 1) }} | ({{ $product->review_count }} Ratings)</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="text-lg sm:text-xl font-bold text-gray-900">₹{{ number_format($product->price, 2) }}</span>
                        @if($product->compare_at_price)
                            <span class="text-xs sm:text-sm text-gray-500 line-through">₹{{ number_format($product->compare_at_price, 2) }}</span>
                            <span class="text-xs sm:text-sm text-green-600 font-semibold">{{ $product->discount_percentage }}% Off</span>
                        @endif
                    </div>
                    @if($product->color)
                    <div class="mb-3">
                        <div class="flex space-x-2">
                            @php
                                $colors = array_map('trim', explode(',', $product->color));
                                $colorMap = [
                                    'Black' => 'bg-black',
                                    'Silver' => 'bg-gray-300',
                                    'White' => 'bg-white',
                                    'Chrome' => 'bg-gray-400',
                                    'Gold' => 'bg-yellow-400',
                                    'Brushed Nickel' => 'bg-gray-500',
                                    'Matte Black' => 'bg-gray-900',
                                ];
                            @endphp
                            @foreach(array_slice($colors, 0, 4) as $color)
                                @php
                                    $colorClass = $colorMap[$color] ?? 'bg-gray-300';
                                @endphp
                                <button class="w-6 h-6 rounded-full {{ $colorClass }} border-2 border-gray-300 hover:border-gray-900 transition" title="{{ $color }}"></button>
                            @endforeach
                            @if(count($colors) > 4)
                                <span class="text-xs text-gray-600 self-center">+{{ count($colors) - 4 }}</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    <form action="{{ route('cart.add') }}" method="POST" class="mb-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition text-center text-sm sm:text-base">Add to cart</button>
                    </form>
                    <a href="{{ route('products.show', $product->slug) }}" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- New Arrivals Section -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4 sm:mb-0">New Arrivals</h2>
            <a href="{{ route('products.listing', ['sort' => 'newest']) }}" class="text-gray-900 font-medium hover:underline transition">View All →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach($newArrivals as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 product-card group">
                <div class="relative aspect-square bg-gray-100">
                    @if($product->images->first())
                        <a href="{{ route('products.show', $product->slug) }}">
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-4 group-hover:scale-105 transition duration-300 image-zoom">
                        </a>
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                    @endif
                    <span class="absolute top-2 left-2 bg-blue-500 text-white text-xs font-semibold px-2 py-1 rounded">New</span>
                    @if($product->compare_at_price)
                        <span class="absolute top-2 right-2 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">Sale</span>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        <a href="{{ route('products.show', $product->slug) }}" class="hover:text-gray-600 transition">{{ $product->name }}</a>
                    </h3>
                    <div class="flex items-center mb-2">
                        <div class="flex text-yellow-400 text-xs sm:text-sm">
                            @for($i = 0; $i < 5; $i++)
                                <span>{{ $i < floor($product->rating) ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                        <span class="text-xs sm:text-sm text-gray-600 ml-2">{{ number_format($product->rating, 1) }} | ({{ $product->review_count }} Ratings)</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="text-lg sm:text-xl font-bold text-gray-900">₹{{ number_format($product->price, 2) }}</span>
                        @if($product->compare_at_price)
                            <span class="text-xs sm:text-sm text-gray-500 line-through">₹{{ number_format($product->compare_at_price, 2) }}</span>
                            <span class="text-xs sm:text-sm text-green-600 font-semibold">{{ $product->discount_percentage }}% Off</span>
                        @endif
                    </div>
                    @if($product->color)
                    <div class="mb-3">
                        <div class="flex space-x-2">
                            @php
                                $colors = array_map('trim', explode(',', $product->color));
                                $colorMap = [
                                    'Black' => 'bg-black',
                                    'Silver' => 'bg-gray-300',
                                    'White' => 'bg-white',
                                    'Chrome' => 'bg-gray-400',
                                    'Gold' => 'bg-yellow-400',
                                    'Brushed Nickel' => 'bg-gray-500',
                                    'Matte Black' => 'bg-gray-900',
                                ];
                            @endphp
                            @foreach(array_slice($colors, 0, 4) as $color)
                                @php
                                    $colorClass = $colorMap[$color] ?? 'bg-gray-300';
                                @endphp
                                <button class="w-6 h-6 rounded-full {{ $colorClass }} border-2 border-gray-300 hover:border-gray-900 transition" title="{{ $color }}"></button>
                            @endforeach
                            @if(count($colors) > 4)
                                <span class="text-xs text-gray-600 self-center">+{{ count($colors) - 4 }}</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    <form action="{{ route('cart.add') }}" method="POST" class="mb-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition text-center text-sm sm:text-base">Add to cart</button>
                    </form>
                    <a href="{{ route('products.show', $product->slug) }}" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Shop By Category Section -->
<section class="py-12 sm:py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 sm:mb-8 text-center">Shop By Category</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4 sm:gap-6">
            @foreach($categories as $category)
            <a href="{{ route('products.listing', ['category' => $category->slug]) }}" class="group text-center">
                <div class="bg-white rounded-lg p-4 sm:p-6 hover:shadow-lg transition-all duration-300 border border-gray-200 hover:border-gray-300">
                    <div class="w-12 h-12 sm:w-16 sm:h-16 mx-auto mb-3 bg-gray-100 rounded-full flex items-center justify-center group-hover:bg-gray-200 transition">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="text-xs sm:text-sm font-medium text-gray-900 group-hover:text-gray-600 transition">{{ $category->name }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Instagram Section -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Join Us on Instagram</h2>
            <p class="text-gray-600">Follow us for the latest updates and inspiration</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-2 sm:gap-4">
            @forelse($instagramPosts as $post)
            <a href="{{ $post->link_url ?? '#' }}" target="{{ $post->link_url ? '_blank' : '_self' }}" class="relative aspect-square bg-gray-200 rounded-lg overflow-hidden group cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </div>
                <img 
                    src="{{ $post->image_url ?? asset('images/placeholder.png') }}" 
                    alt="Instagram Post" 
                    class="w-full h-full object-cover"
                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}';"
                >
            </a>
            @empty
          @for($i = 1; $i <= 6; $i++)
                <div class="relative aspect-square bg-gray-200 rounded-lg overflow-hidden group cursor-pointer">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 ..."/>
                        </svg>
                    </div>
            
                    <img 
                        src="{{ asset('images/instagram-placeholder.png') }}" 
                        alt="Instagram Post {{ $i }}" 
                        class="w-full h-full object-cover"
                        loading="lazy"
                    >
                </div>
            @endfor
            @endforelse
        </div>
    </div>
</section>

{{-- <!-- App Download Section -->
<section class="py-12 sm:py-16 bg-gradient-to-r from-gray-900 to-gray-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center justify-between">
            <div class="flex-1 mb-8 lg:mb-0 lg:mr-8 text-center lg:text-left">
                <h2 class="text-2xl sm:text-3xl font-bold mb-4">Download the app now!</h2>
                <p class="text-lg sm:text-xl mb-6 text-gray-300">Get <span class="font-bold text-white">Rs.150 Off</span> On First App Purchase</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#" class="inline-block">
                        <img src="https://via.placeholder.com/180x60?text=App+Store" alt="Download on App Store" class="h-12 sm:h-14">
                    </a>
                    <a href="#" class="inline-block">
                        <img src="https://via.placeholder.com/180x60?text=Google+Play" alt="Get it on Google Play" class="h-12 sm:h-14">
                    </a>
                </div>
            </div>
            <div class="flex-shrink-0">
                <div class="w-48 h-48 sm:w-64 sm:h-64 bg-white/10 rounded-2xl flex items-center justify-center">
                    <svg class="w-32 h-32 sm:w-40 sm:h-40 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section> --}}

@push('styles')
<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    function openVideoModal(productSlug, productName, videoUrl) {
        if (!videoUrl) {
            // If no video URL, redirect to product page
            window.location.href = '/products/' + productSlug;
            return;
        }
        
        // Convert YouTube/Vimeo URL to embed format
        let embedUrl = '';
        if (videoUrl.includes('youtube.com/watch')) {
            const urlParams = new URLSearchParams(new URL(videoUrl).search);
            const videoId = urlParams.get('v');
            if (videoId) {
                embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
            }
        } else if (videoUrl.includes('youtu.be/')) {
            const videoId = videoUrl.split('youtu.be/')[1].split('?')[0];
            embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
        } else if (videoUrl.includes('vimeo.com/')) {
            const videoId = videoUrl.split('vimeo.com/')[1].split('?')[0];
            embedUrl = `https://player.vimeo.com/video/${videoId}?autoplay=1`;
        }
        
        if (embedUrl) {
            const modal = document.getElementById('videoModal');
            const player = document.getElementById('videoPlayer');
            const title = document.getElementById('videoTitle');
            
            title.textContent = productName;
            player.innerHTML = `<iframe src="${embedUrl}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="w-full h-full"></iframe>`;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        } else {
            // If URL format not recognized, redirect to product page
            window.location.href = '/products/' + productSlug;
        }
    }
    
    function closeVideoModal() {
        const modal = document.getElementById('videoModal');
        const player = document.getElementById('videoPlayer');
        
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
        
        // Stop video
        player.innerHTML = '';
    }
    
    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeVideoModal();
        }
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".heroSwiper", {
        slidesPerView: 1,        // 🔥 THIS FIXES MULTIPLE SLIDES ISSUE
        loop: true,
        effect: "fade",
        speed: 1000,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
    });
});
</script>
@endpush

<!-- Video Modal -->
<div id="videoModal" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center" onclick="closeVideoModal()">
    <div class="relative w-full max-w-4xl mx-4" onclick="event.stopPropagation()">
        <button onclick="closeVideoModal()" class="absolute -top-10 right-0 text-white hover:text-gray-300 transition">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <div class="bg-gray-900 rounded-lg overflow-hidden">
            <div class="aspect-video bg-gray-800 flex items-center justify-center">
                <div id="videoPlayer" class="w-full h-full"></div>
            </div>
            <div class="p-4 text-center">
                <p class="text-white text-lg" id="videoTitle"></p>
            </div>
        </div>
    </div>
</div>

@endsection

