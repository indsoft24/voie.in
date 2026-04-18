@extends('layouts.app')

@section('title', 'FAQs - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Frequently Asked Questions</h1>
        <p class="text-lg sm:text-xl text-gray-300">Find answers to common questions</p>
    </div>
</section>

<!-- FAQs Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-6">
            <!-- FAQ Item -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">What is Voie's return policy?</h3>
                <p class="text-gray-700">We offer a 30-day return and exchange policy. Products must be in original condition with all packaging intact. Please contact our customer service team to initiate a return.</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Do you offer installation services?</h3>
                <p class="text-gray-700">Yes, we provide professional installation services for all our products. Our expert technicians ensure proper installation and provide guidance on maintenance.</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">What warranty do you provide?</h3>
                <p class="text-gray-700">We offer best-in-class warranty up to 10 years on select products. Warranty terms vary by product category. Please check individual product pages for specific warranty information.</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">How long does delivery take?</h3>
                <p class="text-gray-700">Standard delivery takes 5-7 business days. Express delivery options are available for select locations. You'll receive tracking information once your order is shipped.</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">What payment methods do you accept?</h3>
                <p class="text-gray-700">We accept all major credit cards, debit cards, UPI, net banking, and cash on delivery. All transactions are secure and encrypted.</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Do you ship pan-India?</h3>
                <p class="text-gray-700">Yes, we deliver to all major cities and towns across India. Shipping charges may vary based on location. Free shipping is available on orders above ₹5,000.</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Can I track my order?</h3>
                <p class="text-gray-700">Yes, once your order is confirmed, you'll receive a tracking number via email and SMS. You can track your order status in real-time through our website or mobile app.</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">What if I receive a damaged product?</h3>
                <p class="text-gray-700">We guarantee damage-free delivery. If you receive a damaged product, please contact us within 48 hours with photos. We'll arrange for a replacement or full refund immediately.</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Do you have physical stores?</h3>
                <p class="text-gray-700">We are primarily a digital-first brand. However, we have partner showrooms in select cities. Check our store locator for the nearest location.</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">How can I contact customer support?</h3>
                <p class="text-gray-700">You can reach us via email at support@voieindia.com, call us at +91-1234567890, or use our live chat feature on the website. Our support team is available 24/7.</p>
            </div>
        </div>

        <div class="mt-12 bg-gray-900 text-white rounded-lg p-8 text-center">
            <h2 class="text-2xl font-bold mb-4">Still Have Questions?</h2>
            <p class="text-gray-300 mb-6">Our customer support team is here to help you with any queries.</p>
            <a href="mailto:support@voieindia.com" class="inline-block bg-white text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">Contact Support</a>
        </div>
    </div>
</section>

@endsection

