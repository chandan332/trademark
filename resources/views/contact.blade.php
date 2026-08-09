@extends('layouts.app')

@section('title', 'Contact Us - Trademarkapply')
@section('description', 'Contact Trademark Apply for trademark registration help in India. Get expert guidance for brand name, logo, and business trademark filing and support.')

@section('content')
<!-- Page Banner -->
<section class="bg-[#0B1C3F] py-16 px-8 text-center">
    <h1 class="text-4xl md:text-5xl font-bold text-white tracking-wide">Contact Us</h1>
    <p class="text-gray-300 mt-4 text-sm max-w-2xl mx-auto">
        Have questions about trademark registration? Our team is here to provide professional guidance.
    </p>
</section>

<!-- Contact Section (Info + Form) -->
<section class="py-20 px-8 bg-gray-50" id="contact-form">
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-16">

        <!-- Left Column: Contact Form -->
        <div class="lg:w-7/12 bg-white p-8 md:p-10 rounded-2xl shadow-xl border border-gray-100">
            <h3 class="text-2xl font-bold text-[#0B1C3F] mb-2">Send Us a Message</h3>
            <p class="text-gray-500 text-sm mb-8">Need assistance with your trademark registration? Fill out the contact form and our team will get back to you shortly.</p>
            
            <form action="#" method="POST" class="space-y-6">
                <!-- Laravel CSRF Token (Uncomment when hooking up the backend) -->
                <!-- @csrf -->
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" placeholder="Enter your full name" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Mobile Number <span class="text-red-500">*</span></label>
                        <input type="tel" name="phone" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" placeholder="+91 xxxxx xxxxx" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" placeholder="your@email.com" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Brand Name</label>
                        <input type="text" name="brand_name" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" placeholder="Name of your brand">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                    <textarea name="message" rows="4" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition resize-none" placeholder="How can we help you?"></textarea>
                </div>

                <button type="submit" class="w-full bg-[#0B1C3F] hover:bg-blue-900 text-white font-bold text-lg py-4 rounded-md shadow-lg transition duration-300">
                    Submit Message
                </button>
            </form>
        </div>

        <!-- Right Column: Contact Information -->
        <div class="lg:w-5/12">
            <h2 class="text-3xl font-bold text-[#0B1C3F] mb-6 relative inline-block">
                Get in Touch
                <span class="absolute bottom-0 left-0 w-1/3 h-1 bg-orange-500 mt-2"></span>
            </h2>
            <p class="text-gray-600 mb-10 leading-relaxed">
                Whether you need information about trademark registration, required documents or the application process, feel free to contact us. We aim to respond as quickly as possible.
            </p>
            
            <div class="space-y-8">
                <!-- Address -->
                <div class="flex items-start">
                    <div class="w-12 h-12 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center text-xl shrink-0 mr-4 shadow-sm">📍</div>
                    <div>
                        <h4 class="font-bold text-gray-800 text-lg">Office Address</h4>
                        <p class="text-gray-500 mt-1">8/5 mominpore road kolkata</p>
                    </div>
                </div>
                <!-- Phone -->
                <div class="flex items-start">
                    <div class="w-12 h-12 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center text-xl shrink-0 mr-4 shadow-sm">📞</div>
                    <div>
                        <h4 class="font-bold text-gray-800 text-lg">Phone</h4>
                        <p class="text-gray-500 mt-1"><a href="tel:+917605890360" class="hover:text-orange-500 transition">+91 76058 90360</a></p>
                    </div>
                </div>
                <!-- Email -->
                <div class="flex items-start">
                    <div class="w-12 h-12 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center text-xl shrink-0 mr-4 shadow-sm">📧</div>
                    <div>
                        <h4 class="font-bold text-gray-800 text-lg">Email</h4>
                        <p class="text-gray-500 mt-1"><a href="mailto:info@trademarkapply.in" class="hover:text-orange-500 transition">info@trademarkapply.in</a></p>
                    </div>
                </div>
                <!-- Business Hours -->
                <div class="flex items-start">
                    <div class="w-12 h-12 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center text-xl shrink-0 mr-4 shadow-sm">🕒</div>
                    <div>
                        <h4 class="font-bold text-gray-800 text-lg">Business Hours</h4>
                        <p class="text-gray-500 mt-1">Monday – Saturday | 11:00 AM – 8:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Tagline -->
<section class="py-16 px-8 bg-linear-to-r from-orange-500 to-yellow-500 text-center">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-[#0B1C3F] mb-2">Trademarkapply</h2>
        <p class="text-xl text-white font-medium">Professional Trademark Registration Assistance Across India.</p>
    </div>
</section>
@endsection