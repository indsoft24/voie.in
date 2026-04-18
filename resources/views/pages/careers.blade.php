@extends('layouts.app')

@section('title', 'Careers - Voie')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gray-900 h-[40vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">Join Our Team</h1>
        <p class="text-lg sm:text-xl text-gray-300">Build your career with India's leading digital brand</p>
    </div>
</section>

<!-- Careers Content -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Why Work With Us?</h2>
            <p class="text-gray-700 text-lg">At Voie, we believe in fostering a culture of innovation, growth, and excellence.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="w-12 h-12 bg-gray-900 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Growth Opportunities</h3>
                <p class="text-gray-700">We invest in our employees' professional development and provide clear career progression paths.</p>
            </div>

            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="w-12 h-12 bg-gray-900 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Collaborative Environment</h3>
                <p class="text-gray-700">Work with talented professionals in a supportive and inclusive workplace culture.</p>
            </div>

            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="w-12 h-12 bg-gray-900 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Competitive Benefits</h3>
                <p class="text-gray-700">We offer competitive salaries, health insurance, and comprehensive benefits packages.</p>
            </div>

            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="w-12 h-12 bg-gray-900 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Innovation Focus</h3>
                <p class="text-gray-700">Be part of a team that's shaping the future of digital commerce in India.</p>
            </div>
        </div>

        <div class="bg-gray-50 rounded-lg p-8 mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Open Positions</h2>
            <div class="space-y-4">
                <div class="bg-white p-6 rounded-lg border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Senior Product Manager</h3>
                    <p class="text-gray-600 mb-4">Delhi, Full-time</p>
                    <p class="text-gray-700 mb-4">We are looking for an experienced Product Manager to lead our product development initiatives.</p>
                    <a href="mailto:careers@voieindia.com?subject=Application for Senior Product Manager" class="inline-block bg-gray-900 text-white px-6 py-2 rounded-md hover:bg-gray-800 transition">Apply Now</a>
                </div>

                <div class="bg-white p-6 rounded-lg border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Digital Marketing Specialist</h3>
                    <p class="text-gray-600 mb-4">Delhi, Full-time</p>
                    <p class="text-gray-700 mb-4">Join our marketing team to drive brand awareness and customer engagement through digital channels.</p>
                    <a href="mailto:careers@voieindia.com?subject=Application for Digital Marketing Specialist" class="inline-block bg-gray-900 text-white px-6 py-2 rounded-md hover:bg-gray-800 transition">Apply Now</a>
                </div>

                <div class="bg-white p-6 rounded-lg border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Customer Success Manager</h3>
                    <p class="text-gray-600 mb-4">Ahmedabad, Full-time</p>
                    <p class="text-gray-700 mb-4">Help us deliver exceptional customer experiences and build lasting relationships.</p>
                    <a href="mailto:careers@voieindia.com?subject=Application for Customer Success Manager" class="inline-block bg-gray-900 text-white px-6 py-2 rounded-md hover:bg-gray-800 transition">Apply Now</a>
                </div>
            </div>
        </div>

        <div class="text-center bg-gray-900 text-white rounded-lg p-8">
            <h2 class="text-2xl font-bold mb-4">Don't See a Role That Fits?</h2>
            <p class="text-gray-300 mb-6">We're always looking for talented individuals. Send us your resume and we'll keep you in mind for future opportunities.</p>
            <a href="mailto:careers@voieindia.com" class="inline-block bg-white text-gray-900 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">Send Your Resume</a>
        </div>
    </div>
</section>

@endsection

