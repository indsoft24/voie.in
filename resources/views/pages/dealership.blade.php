@extends('layouts.app')

@section('title', 'Dealership Enquiry - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Dealership Enquiry</h1>
        <p class="text-lg sm:text-xl text-gray-300">Join the Voie family as a dealer</p>
    </div>
</section>

<!-- Dealership Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Become a Voie Dealer</h2>
            <p class="text-gray-700 text-lg">Partner with India's leading digital brand in kitchen and bathroom fittings</p>
        </div>

        <div class="bg-gray-50 rounded-lg p-8 mb-12">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Why Partner with Voie?</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">✓ Competitive Margins</h4>
                    <p class="text-gray-700 text-sm">Attractive dealer margins and incentives</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">✓ Marketing Support</h4>
                    <p class="text-gray-700 text-sm">Comprehensive marketing materials and campaigns</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">✓ Training Programs</h4>
                    <p class="text-gray-700 text-sm">Product and sales training for your team</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">✓ Exclusive Territories</h4>
                    <p class="text-gray-700 text-sm">Protected territories for authorized dealers</p>
                </div>
            </div>
        </div>

        <form class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 space-y-6">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Dealership Application Form</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Company/Store Name *</label>
                    <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Contact Person Name *</label>
                    <input type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                    <input type="tel" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Business Address *</label>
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
                <label class="block text-sm font-medium text-gray-700 mb-2">Years in Business</label>
                <input type="number" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Current Product Lines</label>
                <textarea rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900" placeholder="List your current product lines or brands"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Investment Capacity</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                    <option value="">Select range</option>
                    <option>Below ₹5 Lakhs</option>
                    <option>₹5-10 Lakhs</option>
                    <option>₹10-25 Lakhs</option>
                    <option>₹25-50 Lakhs</option>
                    <option>Above ₹50 Lakhs</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Additional Information</label>
                <textarea rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900" placeholder="Tell us about your business and why you want to partner with Voie"></textarea>
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800 transition">Submit Application</button>
        </form>

        <div class="mt-12 bg-gray-900 text-white rounded-lg p-8 text-center">
            <h3 class="text-2xl font-bold mb-4">Have Questions?</h3>
            <p class="text-gray-300 mb-6">Our business development team is ready to answer your questions about dealership opportunities.</p>
            <a href="mailto:dealership@voieindia.com" class="inline-block bg-white text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">Email Us</a>
        </div>
    </div>
</section>

@endsection

