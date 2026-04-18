@extends('layouts.app')

@section('title', 'Warranty Policy - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Warranty Policy</h1>
        <p class="text-lg sm:text-xl text-gray-300">(Kitchen & Bathroom Fittings)</p>
    </div>
</section>

<!-- Warranty Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none text-gray-700">

            <p class="mb-6 font-medium">
                At <strong>Voie.in</strong>, we are committed to delivering durable and high-quality 
                Kitchen & Bathroom Fittings including Grating & Floor Drainers, Showers & Arms, and Bathroom Accessories.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">1. Warranty Coverage</h2>
            <p class="mb-4">Selected products come with a limited warranty against:</p>
            <ul class="list-disc list-inside space-y-2 mb-6">
                <li>Manufacturing defects</li>
                <li>Material defects</li>
                <li>Functional issues under normal residential usage</li>
            </ul>
            <p class="mb-6">
                Warranty (if applicable) is mentioned on the individual product page.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">2. Warranty Does NOT Cover</h2>
            <ul class="list-disc list-inside space-y-2 mb-6">
                <li>Improper installation</li>
                <li>Damage due to incorrect plumbing pressure</li>
                <li>Physical damage after installation</li>
                <li>Rusting due to chemical cleaners</li>
                <li>Wear & tear from regular usage</li>
                <li>Unauthorized repairs or modifications</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">3. Warranty Period</h2>
            <p class="mb-6">
                Warranty period varies by product and is clearly mentioned on the product page.
                The warranty period starts from the date of delivery/invoice date.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">4. Warranty Claim Process</h2>
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <p class="mb-3">To raise a warranty claim:</p>
                <ul class="list-disc list-inside space-y-2">
                    <li>Email us at <strong>support@voie.in</strong></li>
                    <li>Share Order ID</li>
                    <li>Share installation proof (if applicable)</li>
                    <li>Attach clear photos/videos of the issue</li>
                </ul>
                <p class="mt-4">
                    Our team will respond within <strong>3–5 business days</strong>.
                </p>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">5. Resolution</h2>
            <ul class="list-disc list-inside space-y-2 mb-6">
                <li>Product may be repaired or replaced after verification.</li>
                <li>If replacement is unavailable, store credit may be issued.</li>
                <li>Voie.in reserves the right to inspect the product before approval.</li>
            </ul>

            <div class="bg-gray-900 text-white rounded-lg p-8 text-center mt-12">
                <h2 class="text-2xl font-bold mb-4">Need Help?</h2>
                <p class="text-gray-300 mb-6">
                    Our support team is here to assist you with warranty-related queries.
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