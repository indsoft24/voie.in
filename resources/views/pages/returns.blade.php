@extends('layouts.app')

@section('title', 'Return & Refund Policy - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Return & Refund Policy</h1>
        <p class="text-lg sm:text-xl text-gray-300">Kitchen & Bathroom Fittings</p>
    </div>
</section>

<!-- Policy Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none">

            <h2 class="text-3xl font-bold text-gray-900 mb-6">Return & Replacement Policy</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Due to the nature of plumbing and bathroom fittings, we allow <strong>Replacement Only</strong>. 
                Returns are not accepted once the product has been installed.
            </p>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Eligible Reasons for Replacement</h2>
            <p class="text-gray-700 mb-4">Replacement is applicable only in case of:</p>
            <ul class="list-disc list-inside text-gray-700 space-y-2 mb-6">
                <li>Physical damage at the time of delivery</li>
                <li>Defective product</li>
                <li>Wrong product delivered</li>
                <li>Missing parts or accessories</li>
            </ul>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Replacement Period</h2>
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <p class="text-gray-700">
                    Customers must raise a replacement request within 
                    <strong>10 days from the date of delivery</strong>.
                </p>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Important Conditions</h2>
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 mb-6">
                <ul class="space-y-3 text-gray-700">
                    <li>Product must be unused and not installed</li>
                    <li>Product must be in original packaging</li>
                    <li>MRP tag and all accessories must be intact</li>
                    <li>Unboxing video is mandatory for damaged or wrong item claims</li>
                    <li><strong>Installed products are not eligible for return or replacement</strong></li>
                </ul>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Non-Returnable Items</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-2 mb-6">
                <li>Installed products</li>
                <li>Used items</li>
                <li>Products damaged after delivery due to mishandling</li>
                <li>Items without original packaging</li>
            </ul>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Refund Policy</h2>
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <p class="text-gray-700 mb-4">Refunds are applicable only if:</p>
                <ul class="list-disc list-inside text-gray-700 space-y-2 mb-4">
                    <li>Replacement stock is unavailable</li>
                    <li>Order is cancelled before dispatch</li>
                </ul>
                <p class="text-gray-700">
                    Refunds will be processed within <strong>7–10 business days</strong> 
                    to the original payment method.
                </p>
            </div>

            <div class="bg-gray-900 text-white rounded-lg p-8 text-center mt-12">
                <h2 class="text-2xl font-bold mb-4">Need Help?</h2>
                <p class="text-gray-300 mb-6">
                    For replacement requests or refund queries, please contact our customer support team.
                </p>
                <a href="{{ route('pages.contact') }}" 
                   class="inline-block bg-white text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">
                    Contact Support
                </a>
            </div>

        </div>
    </div>
</section>

@endsection