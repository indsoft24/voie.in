@extends('layouts.app')

@section('title', 'Warranty Registration - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Warranty Registration</h1>
        <p class="text-lg sm:text-xl text-gray-300">Register your product to activate warranty</p>
    </div>
</section>

<!-- Registration Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Register Your Product</h2>
            <p class="text-gray-700 text-lg">Complete warranty registration within 30 days of purchase to activate your warranty coverage</p>
        </div>

        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-lg mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Important Information</h3>
            <ul class="space-y-1 text-gray-700 text-sm">
                <li>• Warranty registration must be completed within 30 days of purchase</li>
                <li>• Keep your purchase receipt and warranty card safe</li>
                <li>• You'll receive a warranty certificate via email after registration</li>
                <li>• Registration is required for warranty claims</li>
            </ul>
        </div>

        <form class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 space-y-6">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Product Information</h3>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product Name/Model *</label>
                <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product Serial Number *</label>
                <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                <p class="text-xs text-gray-500 mt-1">Found on the product or packaging</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Purchase Date *</label>
                <input type="date" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Invoice Number *</label>
                <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Invoice *</label>
                <input type="file" accept="image/*,.pdf" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                <p class="text-xs text-gray-500 mt-1">Upload a clear photo or PDF of your purchase invoice</p>
            </div>

            <h3 class="text-2xl font-bold text-gray-900 mb-6 mt-8">Customer Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                    <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                    <input type="tel" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Installation Date</label>
                    <input type="date" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Installation Address</label>
                <textarea rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Installer Name/Company</label>
                <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" required class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-700">I confirm that all information provided is accurate and I agree to the warranty terms *</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800 transition">Register Warranty</button>
        </form>

        <div class="mt-12 bg-gray-900 text-white rounded-lg p-8 text-center">
            <h3 class="text-2xl font-bold mb-4">Need Help with Registration?</h3>
            <p class="text-gray-300 mb-6">Our support team can assist you with warranty registration.</p>
            <a href="{{ route('pages.contact') }}" class="inline-block bg-white text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">Contact Support</a>
        </div>
    </div>
</section>

@endsection

