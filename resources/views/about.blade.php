@extends('layouts.app')

@section('title', 'About Us - Trademarkapply')
@section('description', 'Learn about Trademark Apply’s expert trademark registration services in India for startups, businesses, and individuals protecting their brand identity.')

@section('content')
<!-- Page Banner -->
<section class="bg-[#0B1C3F] py-16 px-8 text-center">
    <h1 class="text-4xl md:text-5xl font-bold text-white tracking-wide">About Us</h1>
    <p class="text-gray-300 mt-4 text-sm max-w-2xl mx-auto">Learn more about our commitment to protecting your brand.</p>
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

<!-- Bottom Tagline -->
<section class="py-16 px-8 bg-linear-to-r from-orange-500 to-yellow-500 text-center">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-[#0B1C3F] mb-2">Trademarkapply</h2>
        <p class="text-xl md:text-2xl text-white font-medium">Protecting Your Brand, Securing Your Identity.</p>
    </div>
</section>
@endsection