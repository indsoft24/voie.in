@extends('layouts.app')

@section('title', 'Installation Videos - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Installation Videos</h1>
        <p class="text-lg sm:text-xl text-gray-300">Step-by-step installation guides for all products</p>
    </div>
</section>

<!-- Videos Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Product Installation Guides</h2>
            <p class="text-gray-700 text-lg">Watch our expert installation videos to install your Voie products correctly</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            <!-- Video Card 1 -->
            <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                <div class="aspect-video bg-gray-200 flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Kitchen Faucet Installation</h3>
                    <p class="text-gray-600 mb-4">Learn how to install a single-handle kitchen faucet step by step.</p>
                    <a href="#" class="text-gray-900 font-medium hover:text-gray-700">Watch Video →</a>
                </div>
            </div>

            <!-- Video Card 2 -->
            <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                <div class="aspect-video bg-gray-200 flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Bathroom Faucet Installation</h3>
                    <p class="text-gray-600 mb-4">Complete guide to installing bathroom faucets with proper sealing.</p>
                    <a href="#" class="text-gray-900 font-medium hover:text-gray-700">Watch Video →</a>
                </div>
            </div>

            <!-- Video Card 3 -->
            <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                <div class="aspect-video bg-gray-200 flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Shower System Installation</h3>
                    <p class="text-gray-600 mb-4">Professional installation guide for shower systems and accessories.</p>
                    <a href="#" class="text-gray-900 font-medium hover:text-gray-700">Watch Video →</a>
                </div>
            </div>

            <!-- Video Card 4 -->
            <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                <div class="aspect-video bg-gray-200 flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Toilet Fitting Installation</h3>
                    <p class="text-gray-600 mb-4">Step-by-step instructions for installing toilet fittings and accessories.</p>
                    <a href="#" class="text-gray-900 font-medium hover:text-gray-700">Watch Video →</a>
                </div>
            </div>

            <!-- Video Card 5 -->
            <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                <div class="aspect-video bg-gray-200 flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Sink Installation Guide</h3>
                    <p class="text-gray-600 mb-4">Complete guide to installing kitchen and bathroom sinks properly.</p>
                    <a href="#" class="text-gray-900 font-medium hover:text-gray-700">Watch Video →</a>
                </div>
            </div>

            <!-- Video Card 6 -->
            <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                <div class="aspect-video bg-gray-200 flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">General Maintenance Tips</h3>
                    <p class="text-gray-600 mb-4">Learn how to maintain your fittings for optimal performance and longevity.</p>
                    <a href="#" class="text-gray-900 font-medium hover:text-gray-700">Watch Video →</a>
                </div>
            </div>
        </div>

        <div class="bg-gray-900 text-white rounded-lg p-8 text-center">
            <h2 class="text-2xl font-bold mb-4">Need Professional Installation?</h2>
            <p class="text-gray-300 mb-6">Our certified plumbers can install your products professionally. Contact us to schedule an installation.</p>
            <a href="{{ route('pages.contact') }}" class="inline-block bg-white text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">Book Installation</a>
        </div>
    </div>
</section>

@endsection

