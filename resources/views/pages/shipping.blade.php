@extends('layouts.app')

@section('title', 'Shipping, Cancellation & COD Policy - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Shipping & Related Policies</h1>
        <p class="text-lg sm:text-xl text-gray-300">Clear, transparent and customer-friendly policies</p>
    </div>
</section>

<!-- Content Section -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none text-gray-700">

            <!-- SHIPPING POLICY -->
            <h2 class="text-2xl font-bold text-gray-900 mt-4 mb-4">Shipping Policy</h2>
            <p class="mb-6">
                At <strong>Voie.in</strong>, we aim to deliver your kitchen & bathroom fittings safely and quickly.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">1. Processing Time</h3>
            <ul class="list-disc list-inside space-y-2 mb-6">
                <li>Orders are processed within 1–3 business days.</li>
                <li>Custom or bulk orders may take longer.</li>
            </ul>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">2. Delivery Timeline</h3>
            <ul class="list-disc list-inside space-y-2 mb-6">
                <li><strong>Metro cities:</strong> 3–5 business days</li>
                <li><strong>Other locations:</strong> 5–8 business days</li>
                <li>Delivery timelines may vary due to courier or location conditions.</li>
            </ul>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">3. Shipping Charges</h3>
            <p class="mb-6">
                Shipping charges (if applicable) will be displayed at checkout.
                Free shipping may apply on selected products or minimum order value.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">4. Order Tracking</h3>
            <p class="mb-6">
                Tracking details will be shared via Email and SMS (if provided).
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">5. Delays</h3>
            <p class="mb-10">
                Voie.in is not responsible for delays caused by natural disasters, strikes, courier issues,
                or incorrect shipping address provided by the customer.
            </p>

            <!-- CANCELLATION POLICY -->
            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">Order Cancellation Policy</h2>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">1. Before Dispatch</h3>
            <p class="mb-4">
                Orders can be cancelled before dispatch by emailing:
                <strong>support@voie.in</strong>
            </p>
            <p class="mb-6">
                Full refund will be processed within 7–10 business days.
            </p>

            <h3 class="text-xl font-semibold text-gray-900 mt-6 mb-3">2. After Dispatch</h3>
            <p class="mb-10">
                Once shipped, orders cannot be cancelled.
                Customers must follow the Replacement Policy if eligible.
            </p>

            <!-- COD POLICY -->
            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">Cash on Delivery (COD) Policy</h2>

            <ul class="list-disc list-inside space-y-2 mb-6">
                <li>COD may be available on selected products and pincodes.</li>
                <li>Additional COD charges may apply.</li>
                <li>Customers must ensure availability at the delivery location.</li>
            </ul>

            <p class="mb-10">
                Voie.in reserves the right to disable COD for high-value orders,
                repeated failed deliveries, or suspicious orders.
            </p>

            <!-- INSTALLATION DISCLAIMER -->
            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">Installation Disclaimer</h2>

            <p class="mb-4">
                Kitchen & Bathroom fittings must be installed by a professional plumber.
            </p>

            <ul class="list-disc list-inside space-y-2 mb-10">
                <li>Leakage due to improper fitting</li>
                <li>Damage caused during installation</li>
                <li>Incorrect water pressure damage</li>
                <li>Rusting due to harsh chemical cleaners</li>
            </ul>

            <div class="bg-gray-900 text-white rounded-lg p-8 text-center mt-12">
                <h2 class="text-2xl font-bold mb-4">Need Assistance?</h2>
                <p class="text-gray-300 mb-6">
                    Our support team is here to help with shipping, cancellation, or order queries.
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