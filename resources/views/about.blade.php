@extends('layouts.app')

@section('title', 'About Us - Trademarkapply')
@section('description', 'Learn about Trademark Apply’s expert trademark registration services in India for startups, businesses, and individuals protecting their brand identity.')

@section('content')
<!-- Page Banner -->
<section class="bg-[#0B1C3F] py-16 px-8 text-center">
    <h1 class="text-4xl md:text-5xl font-bold text-white tracking-wide">About Trademark Apply</h1>
    <p class="text-gray-300 mt-4 text-sm max-w-2xl mx-auto">Learn how Trademark Apply helps individuals and businesses protect their brands with professional trademark registration support in India.</p>
</section>

<section class="py-8 md:py-16 px-8 bg-white">
    <div class="max-w-6xl mx-auto grid gap-8 lg:grid-cols-[1.2fr_0.8fr] items-start">
        <div>
            <h2 class="text-3xl font-bold text-[#0B1C3F] mb-4">Trusted Trademark Support for Brands Across India</h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                Trademark Apply is committed to making trademark registration simple, transparent, and accessible for startups, entrepreneurs, and established businesses.
            </p>
            <p class="text-gray-600 leading-relaxed">
                From trademark search and filing to objection handling and renewal guidance, our team supports clients at every stage of the brand protection journey.
            </p>
        </div>
        <div class="bg-orange-50 border border-orange-100 rounded-2xl p-6 shadow-sm">
            <h3 class="text-xl font-bold text-[#0B1C3F] mb-3">What We Help With</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li>• Trademark registration for new and existing brands</li>
                <li>• Expert guidance for brand name and logo protection</li>
                <li>• Support for trademark objections and renewals</li>
                <li>• Easy and professional service for Indian businesses</li>
            </ul>
        </div>
    </div>
</section>

<!-- Welcome Content -->
<section class="py-20 px-8 bg-white">
    <div class="max-w-4xl mx-auto text-center md:text-left">
        <h2 class="text-3xl font-bold text-[#0B1C3F] mb-8 relative inline-block">
            Welcome to Trademarkapply
            <span class="absolute bottom-0 left-0 w-1/3 h-1 bg-orange-500 mt-2"></span>
        </h2>
        <div class="space-y-6 text-gray-600 leading-relaxed text-lg">
            <p>
                Trademarkapply is dedicated to helping individuals, startups and businesses protect their brand identity through professional trademark registration assistance.
            </p>
            <p>
                We believe every brand deserves legal protection. Our goal is to make the trademark registration process simple, transparent and convenient by providing reliable guidance and dedicated support from application to filing.
            </p>
            <p>
                Whether you are starting a new business or securing an existing brand, Trademarkapply is committed to helping you take the next step towards protecting your valuable identity.
            </p>
        </div>
    </div>
</section>

<!-- Why Choose Us Grid -->
<section class="py-20 px-8 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-[#0B1C3F] mb-12 text-center uppercase tracking-wider">Why Choose Trademarkapply?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <div class="bg-white p-6 rounded-lg shadow-sm border-t-4 border-orange-500 flex items-center space-x-4 transition hover:shadow-md">
                <div class="w-10 h-10 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center font-bold text-lg shrink-0">✓</div>
                <span class="font-semibold text-gray-800">Professional Trademark Registration Assistance</span>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border-t-4 border-orange-500 flex items-center space-x-4 transition hover:shadow-md">
                <div class="w-10 h-10 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center font-bold text-lg shrink-0">✓</div>
                <span class="font-semibold text-gray-800">Simple & Transparent Process</span>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border-t-4 border-orange-500 flex items-center space-x-4 transition hover:shadow-md">
                <div class="w-10 h-10 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center font-bold text-lg shrink-0">✓</div>
                <span class="font-semibold text-gray-800">Dedicated Customer Support</span>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border-t-4 border-orange-500 flex items-center space-x-4 transition hover:shadow-md">
                <div class="w-10 h-10 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center font-bold text-lg shrink-0">✓</div>
                <span class="font-semibold text-gray-800">Secure & Online Process</span>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border-t-4 border-orange-500 flex items-center space-x-4 transition hover:shadow-md">
                <div class="w-10 h-10 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center font-bold text-lg shrink-0">✓</div>
                <span class="font-semibold text-gray-800">Customer-Focused Approach</span>
            </div>

        </div>
    </div>
</section>

<!-- Bottom CTA -->
<section class="py-16 px-8 bg-linear-to-r from-orange-500 to-yellow-500 text-center">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-[#0B1C3F] mb-2">Ready to Protect Your Brand?</h2>
        <p class="text-xl md:text-2xl text-white font-medium mb-6">Speak to our team for trademark registration support tailored to your business.</p>
        <a href="/contact" class="inline-flex items-center bg-[#0B1C3F] text-white px-8 py-4 rounded-full font-bold transition shadow-sm hover:bg-blue-900">
            <span class="text-2xl mr-3">📩</span> Request a Free Consultation
        </a>
    </div>
</section>
@endsection