@extends('layouts.app')

@section('title', 'Register Complaint - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Register Complaint</h1>
        <p class="text-lg sm:text-xl text-gray-300">We're here to resolve your concerns</p>
    </div>
</section>

<!-- Complaint Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">File a Complaint</h2>
            <p class="text-gray-700 text-lg">We take all complaints seriously and will work to resolve your issue promptly</p>
        </div>

        <form class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 space-y-6">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Complaint Details</h3>
            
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
                    <label class="block text-sm font-medium text-gray-700 mb-2">Order Number</label>
                    <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Complaint Category *</label>
                <select required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                    <option value="">Select category</option>
                    <option>Product Quality Issue</option>
                    <option>Delivery Problem</option>
                    <option>Installation Issue</option>
                    <option>Customer Service</option>
                    <option>Billing/Payment Issue</option>
                    <option>Warranty Claim</option>
                    <option>Other</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Complaint Description *</label>
                <textarea rows="6" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900" placeholder="Please provide detailed information about your complaint"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Supporting Documents</label>
                <input type="file" multiple accept="image/*,.pdf" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                <p class="text-xs text-gray-500 mt-1">You can upload photos, invoices, or other relevant documents (Max 5MB per file)</p>
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" required class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-700">I confirm that the information provided is accurate *</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800 transition">Submit Complaint</button>
        </form>

        <div class="mt-12 bg-blue-50 border-l-4 border-blue-400 p-6 rounded-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">What Happens Next?</h3>
            <ul class="space-y-2 text-gray-700 text-sm">
                <li>• You'll receive a complaint reference number via email</li>
                <li>• Our team will review your complaint within 24 hours</li>
                <li>• We'll contact you to discuss the issue and resolution</li>
                <li>• We aim to resolve all complaints within 5-7 business days</li>
            </ul>
        </div>

        <div class="mt-8 bg-gray-900 text-white rounded-lg p-8 text-center">
            <h3 class="text-2xl font-bold mb-4">Need Immediate Assistance?</h3>
            <p class="text-gray-300 mb-6">Call our customer support hotline for urgent issues.</p>
            <a href="tel:+911234567890" class="inline-block bg-white text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">Call +91-1234567890</a>
        </div>
    </div>
</section>

@endsection

