@extends('layouts.app')

@section('title', 'Plumber Registration - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Plumber Registration</h1>
        <p class="text-lg sm:text-xl text-gray-300">Join our network of certified plumbers</p>
    </div>
</section>

<!-- Registration Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Become a Voie Certified Plumber</h2>
            <p class="text-gray-700 text-lg">Get access to exclusive benefits and installation opportunities</p>
        </div>

        <div class="bg-gray-50 rounded-lg p-8 mb-12">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Benefits of Registration</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">✓ Installation Opportunities</h4>
                    <p class="text-gray-700 text-sm">Get referred for customer installation jobs</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">✓ Product Training</h4>
                    <p class="text-gray-700 text-sm">Free training on Voie products and installation</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">✓ Competitive Rates</h4>
                    <p class="text-gray-700 text-sm">Earn competitive installation fees</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">✓ Certification Badge</h4>
                    <p class="text-gray-700 text-sm">Get certified as a Voie authorized installer</p>
                </div>
            </div>
        </div>

        <form class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 space-y-6">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Registration Form</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                    <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                    <input type="tel" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Address *</label>
                <textarea rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                    <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">State *</label>
                    <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Years of Experience *</label>
                <input type="number" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Areas of Service *</label>
                <textarea rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900" placeholder="List the areas/locations where you provide services"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Certifications/Licenses</label>
                <textarea rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900" placeholder="List any relevant certifications or licenses"></textarea>
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" required class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-700">I agree to the terms and conditions *</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800 transition">Submit Registration</button>
        </form>

        <div class="mt-12 bg-gray-900 text-white rounded-lg p-8 text-center">
            <h3 class="text-2xl font-bold mb-4">Questions About Registration?</h3>
            <p class="text-gray-300 mb-6">Contact our plumber relations team for more information.</p>
            <a href="mailto:plumbers@voieindia.com" class="inline-block bg-white text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">Contact Us</a>
        </div>
    </div>
</section>

@endsection

