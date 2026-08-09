@extends('layouts.app')

@section('title', 'Privacy Policy - Trademarkapply')
@section('description', 'Read the Trademark Apply privacy policy for how your personal data is collected, used, and protected when you request trademark services online.')

@section('content')
    <!-- Page Banner -->
    <section class="bg-[#0B1C3F] py-4 md:py-16 px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white tracking-wide">Privacy Policy</h1>
        <p class="text-gray-300 mt-4 text-sm max-w-2xl mx-auto md:text-xl">How Trademark Apply collects, uses, and protects your personal information when you request trademark services online.</p>
    </section>

    <section class="py-8 md:py-16 px-8 bg-white">
        <div class="max-w-5xl mx-auto bg-orange-50 border border-orange-100 rounded-2xl p-6 shadow-sm">
            <h2 class="text-2xl font-bold text-[#0B1C3F] mb-3">Your Privacy Matters</h2>
            <p class="text-gray-600 leading-relaxed">
                We are committed to protecting the personal information you share with us through our website, contact form, and trademark registration service requests.
            </p>
        </div>
    </section>

    <!-- Privacy Policy Content Section -->
    <section class="py-8 md:py-20 px-8 bg-gray-50">
        <div class="max-w-4xl mx-auto">
            
            <!-- Content Container -->
            <div class="bg-white p-8 md:p-10 rounded-2xl shadow-xl border border-gray-100">
                
                <p class="text-gray-600 text-base mb-8 leading-relaxed">
                    At <strong>Trademarkapply</strong>, we value your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use and safeguard the information you share with us through our website.
                </p>

                <div class="space-y-8">
                    <!-- Section 1 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">1. Information We Collect</h2>
                        <p class="text-gray-500 text-sm leading-relaxed mb-2">We may collect the following information:</p>
                        <ul class="list-disc list-inside text-gray-500 text-sm space-y-1 ml-2">
                            <li>Full Name</li>
                            <li>Mobile Number</li>
                            <li>Email Address</li>
                            <li>State</li>
                            <li>Information submitted through our application forms</li>
                        </ul>
                    </div>

                    <!-- Section 2 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">2. How We Use Your Information</h2>
                        <p class="text-gray-500 text-sm leading-relaxed mb-2">Your information may be used to:</p>
                        <ul class="list-disc list-inside text-gray-500 text-sm space-y-1 ml-2">
                            <li>Process your service request</li>
                            <li>Contact you regarding your application</li>
                            <li>Respond to your queries</li>
                            <li>Improve our services and customer support</li>
                            <li>Send important service-related updates</li>
                        </ul>
                    </div>

                    <!-- Section 3 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">3. Information Sharing</h2>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            We do not sell or rent your personal information to third parties. Information may be shared only when required for providing our services or to comply with applicable legal requirements.
                        </p>
                    </div>

                    <!-- Section 4 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">4. Data Security</h2>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            We take reasonable measures to protect your personal information from unauthorized access, misuse or disclosure.
                        </p>
                    </div>

                    <!-- Section 5 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">5. Cookies</h2>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            Our website may use cookies to improve website performance and enhance your browsing experience.
                        </p>
                    </div>

                    <!-- Section 6 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">6. Third-Party Links</h2>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            Our website may contain links to third-party websites. We are not responsible for the privacy practices or content of those websites.
                        </p>
                    </div>

                    <!-- Section 7 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">7. Policy Updates</h2>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            We may update this Privacy Policy from time to time. Any changes will be published on this page with the updated effective date.
                        </p>
                    </div>

                    <!-- Section 8 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">8. Contact Us</h2>
                        <p class="text-gray-500 text-sm leading-relaxed mb-4">
                            If you have any questions regarding this Privacy Policy, please contact us.
                        </p>
                        
                        <!-- Contact Card -->
                        <div class="bg-gray-50 p-5 rounded-xl border border-gray-200 inline-block w-full md:w-auto">
                            <h3 class="text-lg font-bold text-[#0B1C3F] mb-2">Trademarkapply</h3>
                            <ul class="text-gray-600 text-sm space-y-2">
                                <li class="flex items-center">
                                    <span class="mr-2">📧</span> 
                                    <a href="mailto:info@trademarkapply.in" class="hover:text-orange-500 transition">info@trademarkapply.in</a>
                                </li>
                                <li class="flex items-center">
                                    <span class="mr-2">📞</span> 
                                    <a href="tel:+917605890360" class="hover:text-orange-500 transition">+91 7605890360</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-12 px-8 bg-white text-center">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-2xl font-bold text-[#0B1C3F] mb-3">Need Help With Your Privacy Questions?</h2>
            <p class="text-gray-600 mb-6">Contact our team if you need clarification about how your information is handled.</p>
            <a href="/contact" class="inline-flex items-center bg-[#0B1C3F] text-white px-8 py-4 rounded-full font-bold transition shadow-sm hover:bg-blue-900">
                <span class="text-2xl mr-3">📩</span> Contact Us
            </a>
        </div>
    </section>
@endsection