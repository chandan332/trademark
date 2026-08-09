@extends('layouts.app')

@section('title', 'Copyright Registration')
@section('description', 'Register copyright online in India with expert support for literary, artistic, and creative works. Protect your original content with professional guidance.')

@section('content')
<!-- Page Banner -->
<section class="bg-[#0B1C3F] py-4 md:py-16 px-8 text-center">
    <h1 class="text-4xl md:text-5xl font-bold text-white tracking-wide">Copyright Registration</h1>
    <p class="text-gray-300 mt-4 text-sm max-w-2xl mx-auto md:text-xl">Protect Your Creative Work</p>
</section>

<!-- Application & Info Section -->
<section class="py-8 md:py-20 px-8 bg-gray-50">
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-12">
        
        <!-- Left Column: Application Form -->
        <div class="lg:w-1/2 bg-white p-8 md:p-10 rounded-2xl shadow-xl border border-gray-100">
            <h2 class="text-3xl font-bold text-[#0B1C3F] mb-4">Apply Now</h2>
            <p class="text-gray-500 text-sm mb-8 leading-relaxed">
                Secure your original work with professional copyright registration assistance. Complete the application form below to begin your registration process with confidence.
            </p>
            
            <form action="#" method="POST" class="space-y-6">
                <!-- @csrf -->
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" placeholder="Enter your full name" required>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Mobile Number <span class="text-red-500">*</span></label>
                    <input type="tel" name="phone" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" placeholder="+91 xxxxx xxxxx" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">State <span class="text-red-500">*</span></label>
                    <input type="text" name="state" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" placeholder="Enter your state" required>
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold text-lg py-4 rounded-md shadow-lg transition duration-300 transform hover:-translate-y-1">
                    Get Started
                </button>
            </form>
        </div>

        <!-- Right Column: Info & Features -->
        <div class="lg:w-1/2 flex flex-col space-y-10">
            
            <!-- Pricing Banner -->
            <div class="bg-[#0B1C3F] p-8 rounded-xl shadow-lg border border-gray-800 flex items-center justify-between relative overflow-hidden">
                <div class="absolute -right-10 -top-10 w-32 h-32 bg-orange-500 rounded-full opacity-20"></div>
                <div class="relative z-10">
                    <h3 class="text-xl font-semibold text-orange-400 uppercase tracking-widest mb-1">Professional Service Fee</h3>
                    <p class="text-gray-300 text-sm">Includes Professional Assistance</p>
                </div>
                <div class="relative z-10 text-5xl font-bold text-white">
                    ₹2,499
                </div>
            </div>

            <!-- Why Apply Features -->
            <div>
                <h3 class="text-2xl font-bold text-[#0B1C3F] mb-6">Why Choose Trademarkapply Copyright?</h3>
                <ul class="space-y-4">
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span> 
                        <span class="font-medium">Professional Copyright Registration Assistance</span>
                    </li>
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span> 
                        <span class="font-medium">Simple & Hassle-Free Process</span>
                    </li>
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span> 
                        <span class="font-medium">Secure Online Application</span>
                    </li>
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span> 
                        <span class="font-medium">Transparent Pricing</span>
                    </li>
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span> 
                        <span class="font-medium">Dedicated Customer Support</span>
                    </li>
                </ul>
            </div>

            <!-- Protect Your Original Work Info Block -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-[#0B1C3F] mb-3">Protect Your Original Work</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Copyright registration helps establish a formal record of ownership for eligible creative works. Our team assists you through the application process with clear guidance and professional support.
                </p>
            </div>

            <!-- Important Note -->
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 rounded-r-lg shadow-sm">
                <h4 class="font-bold text-yellow-800 mb-2 flex items-center">
                    <span class="mr-2">⚠️</span> Important Note
                </h4>
                <p class="text-sm text-yellow-700 leading-relaxed">
                    The displayed fee is for the service package offered by Trademarkapply. Copyright registration is processed in accordance with applicable laws and the requirements of the relevant government authority. Acceptance or registration is subject to official examination and applicable procedures.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Bottom Help Section -->
<section class="py-16 px-8 bg-white text-center">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-[#0B1C3F] mb-4">Need Help?</h2>
        <p class="text-gray-600 mb-8 text-lg">Have questions before applying? Contact our support team for guidance.</p>
        
        <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
            <a href="tel:+917605890360" class="flex items-center bg-gray-50 border border-gray-200 hover:border-orange-500 text-gray-800 hover:text-orange-500 px-8 py-4 rounded-full font-bold transition shadow-sm">
                <span class="text-2xl mr-3">📞</span> +91 76058 90360
            </a>
            <a href="mailto:info@trademarkapply.in" class="flex items-center bg-gray-50 border border-gray-200 hover:border-orange-500 text-gray-800 hover:text-orange-500 px-8 py-4 rounded-full font-bold transition shadow-sm">
                <span class="text-2xl mr-3">📧</span> info@trademarkapply.in
            </a>
        </div>
    </div>
</section>
@endsection