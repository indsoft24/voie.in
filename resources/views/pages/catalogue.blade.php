@extends('layouts.app')

@section('title', 'E-Catalogue - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">E-Catalogue</h1>
        <p class="text-lg sm:text-xl text-gray-300">Browse our complete product catalog</p>
    </div>
</section>

<!-- Catalogue Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Download Our Product Catalog</h2>
            <p class="text-gray-700 text-lg">Get access to our complete range of kitchen and bathroom fittings</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200 hover:shadow-lg transition">
                <div class="w-16 h-16 bg-gray-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2 text-center">Kitchen Fittings</h3>
                <p class="text-gray-600 text-center mb-4">Complete catalog of kitchen faucets, sinks, and accessories</p>
                <a href="{{ route('products.listing', ['category' => 'kitchen']) }}" class="block w-full bg-gray-900 text-white text-center px-6 py-2 rounded-md hover:bg-gray-800 transition">View Products</a>
            </div>

            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200 hover:shadow-lg transition">
                <div class="w-16 h-16 bg-gray-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2 text-center">Bathroom Fittings</h3>
                <p class="text-gray-600 text-center mb-4">Explore our range of bathroom faucets, showers, and fixtures</p>
                <a href="{{ route('products.listing', ['category' => 'bathroom']) }}" class="block w-full bg-gray-900 text-white text-center px-6 py-2 rounded-md hover:bg-gray-800 transition">View Products</a>
            </div>

            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200 hover:shadow-lg transition">
                <div class="w-16 h-16 bg-gray-900 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2 text-center">Complete Catalog</h3>
                <p class="text-gray-600 text-center mb-4">Download our full product catalog in PDF format</p>
                <a href="#" class="block w-full bg-gray-900 text-white text-center px-6 py-2 rounded-md hover:bg-gray-800 transition">Download PDF</a>
            </div>
        </div>

        <div class="bg-gray-50 rounded-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse by Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('products.listing') }}" class="bg-white p-4 rounded-lg text-center hover:shadow-md transition">
                    <h3 class="font-semibold text-gray-900">All Products</h3>
                </a>
                <a href="{{ route('products.listing', ['area' => 'kitchen']) }}" class="bg-white p-4 rounded-lg text-center hover:shadow-md transition">
                    <h3 class="font-semibold text-gray-900">Kitchen</h3>
                </a>
                <a href="{{ route('products.listing', ['area' => 'bathroom']) }}" class="bg-white p-4 rounded-lg text-center hover:shadow-md transition">
                    <h3 class="font-semibold text-gray-900">Bathroom</h3>
                </a>
                <a href="{{ route('products.listing', ['area' => 'toilet']) }}" class="bg-white p-4 rounded-lg text-center hover:shadow-md transition">
                    <h3 class="font-semibold text-gray-900">Toilet</h3>
                </a>
            </div>
        </div>

        <div class="mt-12 bg-gray-900 text-white rounded-lg p-8 text-center">
            <h2 class="text-2xl font-bold mb-4">Need a Custom Catalog?</h2>
            <p class="text-gray-300 mb-6">Contact us for a customized catalog tailored to your specific requirements.</p>
            <a href="mailto:sales@voieindia.com" class="inline-block bg-white text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">Request Custom Catalog</a>
        </div>
    </div>
</section>

@endsection

