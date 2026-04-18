@extends('layouts.app')

@section('title', 'About Us - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">About Voie.in</h1>
        <p class="text-lg sm:text-xl text-gray-300">Elevating Everyday Living with Premium Bathroom Solutions</p>
    </div>
</section>

<!-- About Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none text-gray-700">

            <p class="mb-6 font-medium">
                <strong>RRCAPRY</strong>, established in 1990, is one of India’s leading sanitary ware brands 
                and a name synonymous with innovation, quality, and advancement in bathroom culture.
            </p>

            <p class="mb-6">
                For over three decades, the brand has continuously evolved, redefining modern bathroom spaces 
                with superior craftsmanship and cutting-edge technology.
            </p>

            <p class="mb-10">
                Now expanding its digital presence through <strong>Voie.in</strong>, we bring premium Kitchen & Bathroom 
                Fittings directly to customers across India with convenience, reliability, and trust.
            </p>

            <!-- Legacy -->
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Legacy of Excellence</h2>
            <p class="mb-4">Since its inception, RRCAPRY has focused on:</p>

            <ul class="list-disc list-inside space-y-2 mb-10">
                <li>Technological innovation</li>
                <li>High manufacturing standards</li>
                <li>Premium quality materials</li>
                <li>Modern and luxurious designs</li>
            </ul>

            <p class="mb-10">
                Our commitment to excellence has made us a trusted and iconic name among Indian consumers 
                who seek not just functionality, but a luxurious and fulfilling bathroom experience.
            </p>

            <!-- Product Range -->
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Product Range at Voie.in</h2>

            <ul class="list-disc list-inside space-y-2 mb-10">
                <li>Grating & Floor Drainers</li>
                <li>Showers & Shower Arms</li>
                <li>Bathroom Accessories</li>
                <li>Premium Kitchen & Bathroom Fittings</li>
            </ul>

            <p class="mb-10">
                Each product is designed to combine durability, elegance, and performance — ensuring long-lasting satisfaction.
            </p>

            <!-- Bathroom Culture -->
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Redefining Bathroom Culture</h2>

            <p class="mb-4">
                We believe a bathroom is more than a functional space — it is a place of restoration and meditation.
            </p>

            <ul class="list-disc list-inside space-y-2 mb-10">
                <li>✔ Elevate aesthetics</li>
                <li>✔ Enhance hygiene</li>
                <li>✔ Improve water efficiency</li>
                <li>✔ Deliver superior performance</li>
            </ul>

            <p class="mb-10">
                RRCAPRY’s life-enhancing clean technology and precision engineering have reached households across India, 
                building a strong presence nationwide.
            </p>

            <!-- Vision -->
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Vision</h2>
            <p class="mb-10">
                Through Voie.in, our mission is to revolutionize the sanitary ware industry by delivering 
                sophisticated, high-quality bathroom solutions online with transparency, trust, and 
                customer satisfaction at the core.
            </p>

            <!-- Why Choose -->
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Why Choose Voie.in?</h2>

            <ul class="list-disc list-inside space-y-2 mb-12">
                <li>Trusted legacy since 1990</li>
                <li>Premium quality standards</li>
                <li>Modern & elegant designs</li>
                <li>Pan-India delivery</li>
                <li>Reliable customer support</li>
            </ul>

            <!-- Closing Section -->
            <div class="bg-gray-900 text-white rounded-lg p-8 text-center">
                <h2 class="text-2xl font-bold mb-4">
                    Experience the Future of Bathroom Luxury
                </h2>
                <p class="text-gray-300 text-lg">
                    Where Innovation Meets Elegance.
                </p>
            </div>

        </div>
    </div>
</section>

@endsection