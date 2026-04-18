@extends('layouts.app')

@section('title', 'Privacy Policy - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Privacy Policy</h1>
        <p class="text-lg sm:text-xl text-gray-300">Your privacy is important to us</p>
    </div>
</section>

<!-- Privacy Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none text-gray-700">

            <p class="mb-6 font-medium">
                At <strong>Voie.in</strong>, your privacy is important to us.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">1. Information We Collect</h2>
            <p class="mb-4">We may collect:</p>
            <ul class="list-disc list-inside space-y-2 mb-6">
                <li>Name</li>
                <li>Phone number</li>
                <li>Email address</li>
                <li>Shipping & billing address</li>
                <li>GST details (if applicable)</li>
                <li>IP address & device information</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">2. How We Use Your Information</h2>
            <p class="mb-4">We use your information to:</p>
            <ul class="list-disc list-inside space-y-2 mb-6">
                <li>Process and deliver orders</li>
                <li>Provide installation coordination (if applicable)</li>
                <li>Send order updates</li>
                <li>Improve website experience</li>
                <li>Offer customer support</li>
            </ul>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">3. Payment Security</h2>
            <p class="mb-6">
                All payments are processed through secure third-party payment gateways.
                Voie.in does not store card or UPI details.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">4. Data Sharing</h2>
            <p class="mb-4">We may share information with:</p>
            <ul class="list-disc list-inside space-y-2 mb-6">
                <li>Courier partners</li>
                <li>Installation partners (if required)</li>
                <li>Payment gateways</li>
                <li>Government authorities (if legally required)</li>
            </ul>
            <p class="mb-6 font-semibold">We do not sell your data.</p>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">5. Cookies Policy</h2>
            <p class="mb-6">
                Voie.in uses cookies to improve user experience and analyze website traffic.
                Users can disable cookies in browser settings.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">6. Data Protection</h2>
            <p class="mb-6">
                We implement appropriate technical and organizational security measures to protect user data.
            </p>

            <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4">7. Contact Information</h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <p><strong>Email:</strong> support@voie.in</p>
                <p><strong>Website:</strong> www.voie.in</p>
            </div>

        </div>
    </div>
</section>

@endsection