<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Voie - Online Store for Kitchen and Bathroom Fittings')</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white text-gray-900 font-sans antialiased overflow-x-hidden">
    
    <!-- Promo Banner -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 text-white text-center py-2 text-xs sm:text-sm font-medium">
        <div class="max-w-7xl mx-auto px-4">
            Republic day sale is live! Use Code: <span class="font-bold">REPUBLIC15</span> at Checkout
        </div>
    </div>

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-xl sm:text-2xl font-bold text-gray-900 hover:text-gray-700 transition">VOIE.</a>
                </div>
                
                <!-- Desktop Navigation Links -->
                <div class="hidden lg:flex space-x-6">
                    <a href="{{ route('products.listing') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium transition">Shop By Area</a>
                    <a href="{{ route('products.listing') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium transition">Categories</a>
                    <a href="{{ route('products.listing', ['sort' => 'newest']) }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium transition">New Arrivals</a>
                    <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium transition">Blog</a>
                    <a href="#" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium transition">Stores</a>
                </div>
                
                <!-- Search and Icons -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <!-- Desktop Search -->
                    <div class="hidden md:block">
                        <form action="{{ route('products.listing') }}" method="GET" class="relative">
                            <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" class="w-48 lg:w-64 px-4 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition">
                        </form>
                    </div>
                    
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-gray-900 relative transition p-2 hover:bg-gray-100 rounded-full">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        @php
                            $cartCount = 0;
                            if (Auth::check()) {
                                $cartCount = Auth::user()->cartItems()->count();
                            } else {
                                $cartCount = \App\Models\CartItem::where('session_id', session()->getId())->count();
                            }
                        @endphp
                        @if($cartCount > 0)
                            <span class="cart-count-badge absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold">{{ $cartCount }}</span>
                        @endif
                    </a>
                    
                    @auth
                        <!-- User Menu -->
                        <div class="hidden md:block relative group">
                            <button class="text-gray-700 hover:text-gray-900 p-2 hover:bg-gray-100 rounded-full transition">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 border border-gray-100">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">Admin Panel</a>
                                @endif
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">My Orders</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">Profile</a>
                                <hr class="my-1 border-gray-200">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">Logout</button>
                                </form>
                            </div>
                        </div>
                    @endauth
                    
                    @guest
                        <div class="hidden sm:flex items-center space-x-2">
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium transition">Login</a>
                            <a href="{{ route('register') }}" class="bg-black text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-800 transition">Register</a>
                        </div>
                    @endguest
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="lg:hidden text-gray-700 hover:text-gray-900 p-2">
                        <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="lg:hidden hidden border-t border-gray-200 bg-white">
            <div class="px-4 pt-2 pb-4 space-y-1">
                <!-- Mobile Search -->
                <form action="{{ route('products.listing') }}" method="GET" class="mb-4">
                    <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" class="w-full px-4 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-gray-900">
                </form>
                
                <a href="{{ route('products.listing') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md transition">Shop By Area</a>
                <a href="{{ route('products.listing') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md transition">Categories</a>
                <a href="{{ route('products.listing', ['sort' => 'newest']) }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md transition">New Arrivals</a>
                <a href="#" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md transition">Stores</a>
                
                @guest
                    <div class="pt-4 border-t border-gray-200">
                        <a href="{{ route('login') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md transition mb-2">Login</a>
                        <a href="{{ route('register') }}" class="block px-3 py-2 text-base font-medium bg-black text-white rounded-md text-center hover:bg-gray-800 transition">Register</a>
                    </div>
                @endguest
                
                @auth
                    <div class="pt-4 border-t border-gray-200">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md transition">Admin Panel</a>
                        @endif
                        <a href="#" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md transition">My Orders</a>
                        <a href="#" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md transition">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md transition">Logout</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen overflow-x-hidden">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Company Info -->
            <div class="mb-8 pb-8 border-b border-gray-800">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
                    <div>
                        <h4 class="font-semibold mb-3">Corporate Office:</h4>
                        <p class="text-gray-400">Plot No.-164, Gali No.-1, Dabri Indl. Area, New Delhi-110045</p>
                        <p class="text-gray-400 mb-2">Email: rrenterprises765@gmail.com</p>
                    </div>
                    <!-- <div>
                        <h4 class="font-semibold mb-3">Works 1:</h4>
                        <p class="text-gray-400">WH No.1 (Part-B) Survey No. 606, Chacharvadi Vasna Mandir Road, Bhat Changodar - Bavla Highway, Ahmedabad - 382213, Gujarat, India.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-3">Works 2:</h4>
                        <p class="text-gray-400">KH No.54//23 MIN 65//3/2/1, 4/2/1/2, Village Kundli, Sonipat, Kundli Industrial Area, Sonipat, Haryana, 131028</p>
                    </div> -->
                    <div>
                        <!--<h4 class="font-semibold mb-3">Contact:</h4>-->
                        <!--<p class="text-gray-400 mb-2">Email: rrenterprises765@gmail.com</p>-->
                        <!-- <p class="text-gray-400">Phone: +919205993317</p> -->
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">QUICK LINKS</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('pages.warranty') }}" class="hover:text-white transition">Warranty Policy</a></li>
                        <li><a href="{{ route('pages.privacy') }}" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.shipping') }}" class="hover:text-white transition">Shipping & Delivery Policy</a></li>
                        <li><a href="{{ route('pages.returns') }}" class="hover:text-white transition">Return & Refund Policy</a></li>
                        <li><a href="{{ route('pages.installation-videos') }}" class="hover:text-white transition">Installation Videos</a></li>
                        <li><a href="{{ route('products.listing') }}" class="hover:text-white transition">Shop All</a></li>
                    </ul>
                </div>

                <!-- Talk To Us -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">TALK TO US</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('pages.contact') }}" class="hover:text-white transition">Contact us</a></li>
                        <li><a href="{{ route('pages.dealership') }}" class="hover:text-white transition">Dealership Enquiry</a></li>
                        <li><a href="{{ route('pages.plumber-registration') }}" class="hover:text-white transition">Plumber Registration</a></li>
                        <li><a href="{{ route('pages.register-complaint') }}" class="hover:text-white transition">Register Complaint</a></li>
                        <li><a href="{{ route('pages.warranty-registration') }}" class="hover:text-white transition">Warranty Registration</a></li>
                    </ul>
                </div>

                <!-- Company -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">COMPANY</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('pages.about') }}" class="hover:text-white transition">About Us</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">Blogs</a></li>
                        <li><a href="{{ route('pages.careers') }}" class="hover:text-white transition">Careers</a></li>
                        <li><a href="{{ route('pages.faqs') }}" class="hover:text-white transition">FAQ's</a></li>
                        <li><a href="{{ route('pages.catalogue') }}" class="hover:text-white transition">E-Catalogue</a></li>
                        <li><a href="{{ route('pages.media') }}" class="hover:text-white transition">Media & Promotion</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
              <div>
    <h3 class="text-lg font-semibold mb-4">Follow Us</h3>

    <div class="flex items-center gap-6 mb-6 text-xl">
        <a href="#" class="text-gray-400 hover:text-white transition">
            <i class="fab fa-facebook-f"></i>
        </a>

        <a href="#" class="text-gray-400 hover:text-white transition">
            <i class="fab fa-instagram"></i>
        </a>

        <a href="#" class="text-gray-400 hover:text-white transition">
            <i class="fab fa-x-twitter"></i>
        </a>

        <a href="#" class="text-gray-400 hover:text-white transition">
            <i class="fab fa-youtube"></i>
        </a>
    </div>

    <p class="text-sm text-gray-400 mb-4">Payment methods accepted</p>

    <div class="flex flex-wrap gap-2 text-xs">
        <span class="px-3 py-1 bg-gray-800 rounded">Visa</span>
        <span class="px-3 py-1 bg-gray-800 rounded">Mastercard</span>
        <span class="px-3 py-1 bg-gray-800 rounded">UPI</span>
        <span class="px-3 py-1 bg-gray-800 rounded">Net Banking</span>
    </div>
</div>

            <!-- Bottom Footer -->
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <p class="text-sm text-gray-400">© 2026 Voie. Made In India</p>
                    <!-- <div class="flex items-center space-x-2 text-sm text-gray-400">
                        <span>Made with</span>
                        <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                        </svg>
                        <span>in India</span>
                    </div> -->
                </div>
            </div>
        </div>
    </footer>

    @push('scripts')
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');
            
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                menuIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
                menuIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            }
        });
    </script>
    @endpush
    
    @stack('scripts')
    
    <!-- Toast Notification System -->
    <script src="{{ asset('js/toast.js') }}"></script>
    <script src="{{ asset('js/cart.js') }}"></script>
    
    <!-- Convert Flash Messages to Toasts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                window.toast.success('{{ session('success') }}');
            @endif
            @if(session('error'))
                window.toast.error('{{ session('error') }}');
            @endif
            @if(session('warning'))
                window.toast.warning('{{ session('warning') }}');
            @endif
            @if(session('info'))
                window.toast.info('{{ session('info') }}');
            @endif
        });
    </script>
</body>
</html>
