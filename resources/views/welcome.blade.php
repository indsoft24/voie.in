<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voie - Online Store for Kitchen and Bathroom Fittings</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900 font-sans antialiased">
    
    <!-- Promo Banner -->
    <div class="bg-black text-white text-center py-2 text-sm">
        Get 3% OFF on All Prepaid Orders! Use Code: <span class="font-semibold">VOIE3</span> at Checkout
    </div>

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <h1 class="text-2xl font-bold text-gray-900">Voie India</h1>
                </div>
                
                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8">
                    <a href="#" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium">Shop By Area</a>
                    <a href="#" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium">Categories</a>
                    <a href="#" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium">New Arrivals</a>
                    <a href="#" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium">Stores</a>
                </div>
                
                <!-- Search and Icons -->
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block">
                        <input type="text" placeholder="Search products..." class="px-4 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                    </div>
                    <button class="text-gray-700 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </button>
                    <button class="text-gray-700 hover:text-gray-900 relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Wallpaper -->
    <section class="relative bg-gray-900 h-[60vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero_wallpaper.png') }}" alt="Luxury Kitchen and Bathroom" class="w-full h-full object-cover opacity-50">
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
        </div>
        <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
            <h2 class="text-5xl md:text-6xl font-bold mb-4">India's Biggest Digital Brand</h2>
            <p class="text-2xl mb-8">in Kitchen & Bathroom Fittings</p>
            <div class="flex justify-center space-x-4">
                <a href="#" class="bg-white text-black px-8 py-3 rounded-md font-medium hover:bg-gray-100 transition">Shop Now</a>
                <a href="#" class="bg-transparent text-white px-8 py-3 rounded-md font-medium border-2 border-white hover:bg-white hover:text-black transition">Explore Categories</a>
            </div>
        </div>
    </section>

    <!-- Watch & Shop Section -->
    <section class="py-12 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 font-[Poppins]" style="font-family: 'Poppins', sans-serif;">Watch & Shop</h2>
            
            <div class="flex overflow-x-auto pb-6 -mx-4 px-4 space-x-4 scrollbar-hide snap-x snap-mandatory">
                
                <!-- Video Card 1 (Embed) -->
                <div class="flex-none w-[270px] h-[480px] relative rounded-lg overflow-hidden snap-center group shadow-lg bg-black">
                    <!-- Ruhe Logo Overlay -->
                    <div class="absolute top-4 right-4 z-20">
                        <span class="text-white font-bold text-xl drop-shadow-md">Voie</span>
                        <div class="absolute -top-1 -right-2 text-[8px] text-white">®</div>
                    </div>

                    <iframe class="w-full h-full object-cover" src="https://www.youtube.com/embed/BLiBoBsLons?autoplay=1&mute=1&loop=1&playlist=BLiBoBsLons&controls=0&rel=0&showinfo=0&modestbranding=1" title="Voie India" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    
                    <!-- Overlay -->
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black via-black/50 to-transparent pointer-events-none"></div>
                    
                    <div class="absolute bottom-4 left-3 right-3 flex items-center space-x-3 pointer-events-auto cursor-pointer p-2 rounded-lg transition">
                        <div class="bg-white p-1 rounded-sm w-12 h-12 flex-shrink-0 flex items-center justify-center">
                            <img src="{{ asset('images/watch_shop/product_thumb.png') }}" alt="Product" class="w-full h-full object-contain">
                        </div>
                        <div class="text-white flex flex-col justify-center">
                            <p class="text-sm font-semibold line-clamp-2 leading-tight drop-shadow-sm">Piano Smart Kitchen Sink (30 x 18 x 9 Inches)</p>
                            <p class="text-xs mt-1"><span class="font-bold">₹33,837</span> <span class="line-through opacity-70 ml-1">₹45,115</span></p>
                        </div>
                    </div>
                </div>

                <!-- Video Card 2 -->
                <div class="flex-none w-[270px] h-[480px] relative rounded-lg overflow-hidden snap-center group shadow-lg cursor-pointer bg-gray-900 border border-gray-100">
                     <!-- Voie Logo Overlay -->
                     <div class="absolute top-4 right-4 z-20">
                        <span class="text-white font-bold text-xl drop-shadow-md">Voie</span>
                        <div class="absolute -top-1 -right-2 text-[8px] text-white">®</div>
                    </div>

                    <img src="{{ asset('stories/kitchen_content.png') }}" alt="Kitchen Sink Video" class="w-full h-full object-cover transition duration-700 group-hover:scale-105 opacity-95 group-hover:opacity-100">
                    
                    <!-- Play Icon -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 z-10">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-md border border-white/30 rounded-full flex items-center justify-center hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>

                    <!-- Overlay -->
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black via-black/50 to-transparent pointer-events-none"></div>
                    
                    <div class="absolute bottom-4 left-3 right-3 flex items-center space-x-3 pointer-events-auto p-2 rounded-lg transition">
                        <div class="bg-white p-1 rounded-sm w-12 h-12 flex-shrink-0 flex items-center justify-center">
                            <img src="{{ asset('stories/kitchen_thumb.png') }}" alt="Product" class="w-full h-full object-contain">
                        </div>
                        <div class="text-white flex flex-col justify-center">
                            <p class="text-sm font-semibold line-clamp-2 leading-tight drop-shadow-sm">Nano Smart Kitchen Sink (30 x 18 x 9 Inches)</p>
                            <p class="text-xs mt-1"><span class="font-bold">₹24,845</span> <span class="line-through opacity-70 ml-1">₹33,128</span></p>
                        </div>
                    </div>
                </div>

                <!-- Video Card 3 -->
                <div class="flex-none w-[270px] h-[480px] relative rounded-lg overflow-hidden snap-center group shadow-lg cursor-pointer bg-gray-900 border border-gray-100">
                     <!-- Voie Logo Overlay -->
                     <div class="absolute top-4 right-4 z-20">
                        <span class="text-white font-bold text-xl drop-shadow-md">Voie</span>
                        <div class="absolute -top-1 -right-2 text-[8px] text-white">®</div>
                    </div>

                    <img src="{{ asset('stories/faucet_content.png') }}" alt="Wash Basin Video" class="w-full h-full object-cover transition duration-700 group-hover:scale-105 opacity-95 group-hover:opacity-100">
                    
                    <!-- Play Icon -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 z-10">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-md border border-white/30 rounded-full flex items-center justify-center hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>

                    <!-- Overlay -->
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black via-black/50 to-transparent pointer-events-none"></div>
                    
                    <div class="absolute bottom-4 left-3 right-3 flex items-center space-x-3 pointer-events-auto p-2 rounded-lg transition">
                        <div class="bg-white p-1 rounded-sm w-12 h-12 flex-shrink-0 flex items-center justify-center">
                            <img src="{{ asset('stories/faucet_thumb.png') }}" alt="Product" class="w-full h-full object-contain">
                        </div>
                        <div class="text-white flex flex-col justify-center">
                            <p class="text-sm font-semibold line-clamp-2 leading-tight drop-shadow-sm">Norma Table Top Wash Basin (18 x 15 x 6 Inches)</p>
                            <p class="text-xs mt-1"><span class="font-bold">₹3,071</span> <span class="line-through opacity-70 ml-1">₹4,724</span></p>
                        </div>
                    </div>
                </div>

                <!-- Video Card 4 -->
                <div class="flex-none w-[270px] h-[480px] relative rounded-lg overflow-hidden snap-center group shadow-lg cursor-pointer bg-gray-900 border border-gray-100">
                     <!-- Voie Logo Overlay -->
                     <div class="absolute top-4 right-4 z-20">
                        <span class="text-white font-bold text-xl drop-shadow-md">Voie</span>
                        <div class="absolute -top-1 -right-2 text-[8px] text-white">®</div>
                    </div>

                    <img src="{{ asset('stories/kitchen_content.png') }}" alt="Quartz Sink Video" class="w-full h-full object-cover transition duration-700 group-hover:scale-105 opacity-95 group-hover:opacity-100">
                    
                    <!-- Play Icon -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 z-10">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-md border border-white/30 rounded-full flex items-center justify-center hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>

                    <!-- Overlay -->
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black via-black/50 to-transparent pointer-events-none"></div>
                    
                    <div class="absolute bottom-4 left-3 right-3 flex items-center space-x-3 pointer-events-auto p-2 rounded-lg transition">
                        <div class="bg-white p-1 rounded-sm w-12 h-12 flex-shrink-0 flex items-center justify-center">
                            <img src="{{ asset('stories/kitchen_thumb.png') }}" alt="Product" class="w-full h-full object-contain">
                        </div>
                        <div class="text-white flex flex-col justify-center">
                            <p class="text-sm font-semibold line-clamp-2 leading-tight drop-shadow-sm">Quartz Double Bowl Kitchen Sink</p>
                            <p class="text-xs mt-1"><span class="font-bold">₹12,514</span> <span class="line-through opacity-70 ml-1">₹16,686</span></p>
                        </div>
                    </div>
                </div>

                <!-- Video Card 5 -->
                 <div class="flex-none w-[270px] h-[480px] relative rounded-lg overflow-hidden snap-center group shadow-lg cursor-pointer bg-gray-900 border border-gray-100">
                     <!-- Voie Logo Overlay -->
                     <div class="absolute top-4 right-4 z-20">
                        <span class="text-white font-bold text-xl drop-shadow-md">Voie</span>
                        <div class="absolute -top-1 -right-2 text-[8px] text-white">®</div>
                    </div>

                    <img src="{{ asset('stories/shower_content.png') }}" alt="Toilet Video" class="w-full h-full object-cover transition duration-700 group-hover:scale-105 opacity-95 group-hover:opacity-100">
                    
                    <!-- Play Icon -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 z-10">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-md border border-white/30 rounded-full flex items-center justify-center hover:scale-110 transition">
                            <svg class="w-6 h-6 text-white ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>

                    <!-- Overlay -->
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black via-black/50 to-transparent pointer-events-none"></div>
                    
                    <div class="absolute bottom-4 left-3 right-3 flex items-center space-x-3 pointer-events-auto p-2 rounded-lg transition">
                        <div class="bg-white p-1 rounded-sm w-12 h-12 flex-shrink-0 flex items-center justify-center">
                            <img src="{{ asset('stories/shower_thumb.png') }}" alt="Product" class="w-full h-full object-contain">
                        </div>
                        <div class="text-white flex flex-col justify-center">
                            <p class="text-sm font-semibold line-clamp-2 leading-tight drop-shadow-sm">Arna Wall-Hung Western Toilet</p>
                            <p class="text-xs mt-1"><span class="font-bold">₹9,875</span> <span class="line-through opacity-70 ml-1">₹15,191</span></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    <!-- Shop By Area Section with Images -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Shop By Area</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <a href="#" class="group cursor-pointer">
                    <div class="relative rounded-lg overflow-hidden aspect-[4/3] hover:shadow-xl transition">
                        <img src="{{ asset('images/toilet_area_banner_1767675402356.png') }}" alt="Toilet Area" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-2xl font-bold text-white">Toilet Area</h3>
                            <p class="text-white/90 text-sm mt-1">Explore Collection →</p>
                        </div>
                    </div>
                </a>

                <a href="#" class="group cursor-pointer">
                    <div class="relative rounded-lg overflow-hidden aspect-[4/3] hover:shadow-xl transition">
                        <img src="{{ asset('images/kitchen_area_banner_1767675417298.png') }}" alt="Kitchen Area" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-2xl font-bold text-white">Kitchen Area</h3>
                            <p class="text-white/90 text-sm mt-1">Explore Collection →</p>
                        </div>
                    </div>
                </a>

                <a href="#" class="group cursor-pointer">
                    <div class="relative rounded-lg overflow-hidden aspect-[4/3] hover:shadow-xl transition">
                        <img src="{{ asset('images/shower_area_banner_1767675432916.png') }}" alt="Shower Area" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-2xl font-bold text-white">Shower Area</h3>
                            <p class="text-white/90 text-sm mt-1">Explore Collection →</p>
                        </div>
                    </div>
                </a>

                <a href="#" class="group cursor-pointer">
                    <div class="relative rounded-lg overflow-hidden aspect-[4/3] hover:shadow-xl transition">
                        <img src="{{ asset('images/grooming_area_banner_1767675449121.png') }}" alt="Grooming Area" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6">
                            <h3 class="text-2xl font-bold text-white">Grooming Area</h3>
                            <p class="text-white/90 text-sm mt-1">Explore Collection →</p>
                        </div>
                    </div>
                </a>

            </div>
        </div>
    </section>
    <!-- Best Sellers Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Best Sellers</h2>
                <a href="#" class="text-gray-900 font-medium hover:underline">View All →</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Product Card 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="relative aspect-square bg-gray-100">
                        <img src="{{ asset('images/products/kitchen_sink_black_1767674081731.png') }}" alt="Nano Smart Kitchen Sink" class="w-full h-full object-contain p-4">
                        <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">Sale</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Nano Smart Kitchen Sink (30 x 18 x 9 Inches)</h3>
                        <div class="flex items-center mb-2">
                            <div class="flex text-yellow-400">
                                <span>★★★★★</span>
                            </div>
                            <span class="text-sm text-gray-600 ml-2">4.7 | (116 Ratings)</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="text-xl font-bold text-gray-900">₹24,845.00</span>
                            <span class="text-sm text-gray-500 line-through">₹33,128.00</span>
                            <span class="text-sm text-green-600 font-semibold">25% Off</span>
                        </div>
                        <div class="flex space-x-2 mb-3">
                            <button class="w-6 h-6 rounded-full bg-black border-2 border-gray-300"></button>
                            <button class="w-6 h-6 rounded-full bg-gray-300 border-2 border-gray-300"></button>
                        </div>
                        <button class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition">Add to cart</button>
                        <a href="#" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="relative aspect-square bg-gray-100">
                        <img src="{{ asset('images/products/kitchen_sink_silver_1767674098214.png') }}" alt="Piano Smart Kitchen Sink" class="w-full h-full object-contain p-4">
                        <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">Sale</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Piano Smart Kitchen Sink (30 x 18 x 9 Inches)</h3>
                        <div class="flex items-center mb-2">
                            <div class="flex text-yellow-400">
                                <span>★★★★★</span>
                            </div>
                            <span class="text-sm text-gray-600 ml-2">4.8 | (89 Ratings)</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="text-xl font-bold text-gray-900">₹33,837.00</span>
                            <span class="text-sm text-gray-500 line-through">₹45,115.00</span>
                            <span class="text-sm text-green-600 font-semibold">24% Off</span>
                        </div>
                        <div class="flex space-x-2 mb-3">
                            <button class="w-6 h-6 rounded-full bg-black border-2 border-gray-300"></button>
                            <button class="w-6 h-6 rounded-full bg-gray-300 border-2 border-gray-300"></button>
                        </div>
                        <button class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition">Add to cart</button>
                        <a href="#" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="relative aspect-square bg-gray-100">
                        <img src="{{ asset('images/products/kitchen_sink_quartz_1767674114801.png') }}" alt="Quartz Single Bowl Kitchen Sink" class="w-full h-full object-contain p-4">
                        <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">Sale</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Quartz Single Bowl Kitchen Sink (24 x 18 x 9 Inches)</h3>
                        <div class="flex items-center mb-2">
                            <div class="flex text-yellow-400">
                                <span>★★★★★</span>
                            </div>
                            <span class="text-sm text-gray-600 ml-2">4.6 | (73 Ratings)</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="text-xl font-bold text-gray-900">₹18,999.00</span>
                            <span class="text-sm text-gray-500 line-through">₹25,999.00</span>
                            <span class="text-sm text-green-600 font-semibold">27% Off</span>
                        </div>
                        <div class="flex space-x-2 mb-3">
                            <button class="w-6 h-6 rounded-full bg-black border-2 border-gray-300"></button>
                            <button class="w-6 h-6 rounded-full bg-gray-400 border-2 border-gray-300"></button>
                        </div>
                        <button class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition">Add to cart</button>
                        <a href="#" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                    </div>
                </div>

                <!-- Product Card 4 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="relative aspect-square bg-gray-100">
                        <img src="{{ asset('images/products/faucet_chrome_1767674132359.png') }}" alt="Chrome Kitchen Faucet" class="w-full h-full object-contain p-4">
                        <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">Sale</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Premium Chrome Kitchen Faucet</h3>
                        <div class="flex items-center mb-2">
                            <div class="flex text-yellow-400">
                                <span>★★★★★</span>
                            </div>
                            <span class="text-sm text-gray-600 ml-2">4.9 | (142 Ratings)</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="text-xl font-bold text-gray-900">₹8,499.00</span>
                            <span class="text-sm text-gray-500 line-through">₹12,999.00</span>
                            <span class="text-sm text-green-600 font-semibold">35% Off</span>
                        </div>
                        <div class="flex space-x-2 mb-3">
                            <button class="w-6 h-6 rounded-full bg-gray-300 border-2 border-gray-900"></button>
                        </div>
                        <button class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition">Add to cart</button>
                        <a href="#" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- New Arrivals Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">New Arrivals</h2>
                <a href="#" class="text-gray-900 font-medium hover:underline">View All →</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- New Product 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="relative aspect-square bg-gray-100">
                        <img src="{{ asset('images/products/shower_panel_modern_1767674161779.png') }}" alt="Smart Shower Panel" class="w-full h-full object-contain p-4">
                        <span class="absolute top-2 left-2 bg-blue-500 text-white text-xs font-semibold px-2 py-1 rounded">New</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Smart Shower Panel System</h3>
                        <div class="flex items-center mb-2">
                            <div class="flex text-yellow-400">
                                <span>★★★★★</span>
                            </div>
                            <span class="text-sm text-gray-600 ml-2">5.0 | (28 Ratings)</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="text-xl font-bold text-gray-900">₹45,999.00</span>
                        </div>
                        <button class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition">Add to cart</button>
                        <a href="#" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                    </div>
                </div>

                <!-- New Product 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="relative aspect-square bg-gray-100">
                        <img src="{{ asset('images/products/toilet_wall_mounted_1767674180613.png') }}" alt="Wall Mounted Toilet" class="w-full h-full object-contain p-4">
                        <span class="absolute top-2 left-2 bg-blue-500 text-white text-xs font-semibold px-2 py-1 rounded">New</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Wall Mounted Western Toilet</h3>
                        <div class="flex items-center mb-2">
                            <div class="flex text-yellow-400">
                                <span>★★★★★</span>
                            </div>
                            <span class="text-sm text-gray-600 ml-2">4.8 | (45 Ratings)</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="text-xl font-bold text-gray-900">₹22,499.00</span>
                        </div>
                        <button class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition">Add to cart</button>
                        <a href="#" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                    </div>
                </div>

                <!-- New Product 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="relative aspect-square bg-gray-100">
                        <img src="{{ asset('images/products/wash_basin_countertop_1767674194291.png') }}" alt="Countertop Wash Basin" class="w-full h-full object-contain p-4">
                        <span class="absolute top-2 left-2 bg-blue-500 text-white text-xs font-semibold px-2 py-1 rounded">New</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Countertop Wash Basin</h3>
                        <div class="flex items-center mb-2">
                            <div class="flex text-yellow-400">
                                <span>★★★★★</span>
                            </div>
                            <span class="text-sm text-gray-600 ml-2">4.7 | (36 Ratings)</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="text-xl font-bold text-gray-900">₹6,999.00</span>
                        </div>
                        <button class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition">Add to cart</button>
                        <a href="#" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                    </div>
                </div>

                <!-- New Product 4 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="relative aspect-square bg-gray-100">
                        <img src="{{ asset('images/products/faucet_bathroom_1767674209388.png') }}" alt="Bathroom Faucet" class="w-full h-full object-contain p-4">
                        <span class="absolute top-2 left-2 bg-blue-500 text-white text-xs font-semibold px-2 py-1 rounded">New</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Premium Bathroom Faucet</h3>
                        <div class="flex items-center mb-2">
                            <div class="flex text-yellow-400">
                                <span>★★★★★</span>
                            </div>
                            <span class="text-sm text-gray-600 ml-2">4.9 | (52 Ratings)</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="text-xl font-bold text-gray-900">₹9,999.00</span>
                        </div>
                        <button class="w-full bg-black text-white py-2 rounded-md font-medium hover:bg-gray-800 transition">Add to cart</button>
                        <a href="#" class="block text-center text-sm text-gray-600 mt-2 hover:text-gray-900">View details</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Shop By Category Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Shop By Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                
                <div class="text-center group cursor-pointer">
                    <div class="bg-white rounded-lg p-6 mb-3 hover:shadow-lg transition aspect-square flex items-center justify-center">
                        <img src="{{ asset('images/products/kitchen_sink_black_1767674081731.png') }}" alt="Smart Sinks" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Smart Sinks</h3>
                </div>

                <div class="text-center group cursor-pointer">
                    <div class="bg-white rounded-lg p-6 mb-3 hover:shadow-lg transition aspect-square flex items-center justify-center">
                        <img src="{{ asset('images/products/faucet_chrome_1767674132359.png') }}" alt="Faucets" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Faucets</h3>
                </div>

                <div class="text-center group cursor-pointer">
                    <div class="bg-white rounded-lg p-6 mb-3 hover:shadow-lg transition aspect-square flex items-center justify-center">
                        <img src="{{ asset('images/products/shower_panel_modern_1767674161779.png') }}" alt="Smart Shower Panel" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Smart Shower Panel</h3>
                </div>

                <div class="text-center group cursor-pointer">
                    <div class="bg-white rounded-lg p-6 mb-3 hover:shadow-lg transition aspect-square flex items-center justify-center">
                        <img src="{{ asset('images/products/toilet_wall_mounted_1767674180613.png') }}" alt="Western Toilets" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Western Toilets</h3>
                </div>

                <div class="text-center group cursor-pointer">
                    <div class="bg-white rounded-lg p-6 mb-3 hover:shadow-lg transition aspect-square flex items-center justify-center">
                        <svg class="w-20 h-20 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Floor Drains</h3>
                </div>

                <div class="text-center group cursor-pointer">
                    <div class="bg-white rounded-lg p-6 mb-3 hover:shadow-lg transition aspect-square flex items-center justify-center">
                        <img src="{{ asset('images/products/wash_basin_countertop_1767674194291.png') }}" alt="Wash Basins" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Wash Basins</h3>
                </div>

                <div class="text-center group cursor-pointer">
                    <div class="bg-white rounded-lg p-6 mb-3 hover:shadow-lg transition aspect-square flex items-center justify-center">
                        <img src="{{ asset('images/products/kitchen_sink_silver_1767674098214.png') }}" alt="Kitchen Sinks" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Kitchen Sinks</h3>
                </div>

                <div class="text-center group cursor-pointer">
                    <div class="bg-white rounded-lg p-6 mb-3 hover:shadow-lg transition aspect-square flex items-center justify-center">
                        <img src="{{ asset('images/products/faucet_bathroom_1767674209388.png') }}" alt="Bathroom Faucets" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Bathroom Faucets</h3>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                
                <!-- About -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">About Voie</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white">About Us</a></li>
                        <li><a href="#" class="hover:text-white">Our Story</a></li>
                        <li><a href="#" class="hover:text-white">Careers</a></li>
                        <li><a href="#" class="hover:text-white">Press</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Customer Service</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white">Shipping & Returns</a></li>
                        <li><a href="#" class="hover:text-white">Warranty</a></li>
                        <li><a href="#" class="hover:text-white">FAQ</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Categories</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white">Kitchen Sinks</a></li>
                        <li><a href="#" class="hover:text-white">Faucets</a></li>
                        <li><a href="#" class="hover:text-white">Shower Panels</a></li>
                        <li><a href="#" class="hover:text-white">Toilets</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Newsletter</h3>
                    <p class="text-sm text-gray-400 mb-4">Subscribe to get special offers and updates</p>
                    <div class="flex">
                        <input type="email" placeholder="Your email" class="flex-1 px-4 py-2 rounded-l-md text-gray-900 focus:outline-none">
                        <button class="bg-white text-gray-900 px-4 py-2 rounded-r-md font-medium hover:bg-gray-100">Subscribe</button>
                    </div>
                </div>

            </div>

            <!-- Bottom Footer -->
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-sm text-gray-400 mb-4 md:mb-0">© 2024 Voie India. All rights reserved.</p>
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
