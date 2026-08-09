@extends('layouts.app')

@section('title', 'Refund Policy - Trademarkapply')
@section('description', 'Review Trademark Apply’s refund policy for trademark and copyright services, including eligibility, timelines, and support for refund requests.')

@section('content')
    <!-- Page Banner -->
    <section class="bg-[#0B1C3F] py-4 md:py-16 px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white tracking-wide">Refund Policy</h1>
        <p class="text-gray-300 mt-4 text-sm max-w-2xl mx-auto md:text-xl">Understand our refund process for trademark and copyright services before you request support.</p>
    </section>

    <section class="py-8 md:py-16 px-8 bg-white">
        <div class="max-w-5xl mx-auto bg-orange-50 border border-orange-100 rounded-2xl p-6 shadow-sm">
            <h2 class="text-2xl font-bold text-[#0B1C3F] mb-3">Clear Refund Guidelines</h2>
            <p class="text-gray-600 leading-relaxed">
                Trademark Apply reviews each refund request individually based on the service status, the information provided, and the applicable terms of the service purchased.
            </p>
        </div>
    </section>

    <!-- Refund Policy Content Section -->
    <section class="py-8 md:py-20 px-8 bg-gray-50">
        <div class="max-w-4xl mx-auto">
            
            <!-- Content Container -->
            <div class="bg-white p-8 md:p-10 rounded-2xl shadow-xl border border-gray-100">
                
                <p class="text-gray-600 text-base mb-8 leading-relaxed">
                    At <strong>Trademarkapply</strong>, customer satisfaction is important to us. This Refund Policy explains how refund requests are handled for the services offered through our website.
                </p>

                <div class="space-y-8">
                    <!-- Section 1 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">Refund Requests</h2>
                        <p class="text-gray-500 text-sm leading-relaxed mb-2">
                            If you believe you are eligible for a refund, please contact our support team with your application details and the reason for your request.
                        </p>
                        <p class="text-gray-500 text-sm leading-relaxed mb-2">
                            <strong>Email:</strong> <a href="mailto:info@trademarkapply.in" class="text-orange-500 hover:underline transition">info@trademarkapply.in</a>
                        </p>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            Our team will review your request and respond within a reasonable time.
                        </p>
                    </div>

                    <!-- Section 2 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">Review Process</h2>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            Each refund request is reviewed individually based on the service status, information provided and the applicable terms of the purchased service.
                        </p>
                    </div>

                    <!-- Section 3 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">Non-Refundable Situations</h2>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            Refunds may not be available after a service has been initiated, documents have been processed, or an application has been prepared or submitted.
                        </p>
                    </div>

                    <!-- Section 4 -->
                    <div>
                        <h2 class="text-xl font-bold text-[#0B1C3F] mb-2">Contact for Refund Assistance</h2>
                        <p class="text-gray-500 text-sm leading-relaxed mb-4">
                            For any refund-related questions or requests, please contact us:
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

                    <!-- Note -->
                    <div class="mt-8 p-4 bg-orange-50 rounded-lg border border-orange-100">
                        <p class="text-gray-600 text-sm italic">
                            <strong>Note:</strong> Refund decisions are made in accordance with this policy and the terms applicable to the service purchased.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <section class="py-12 px-8 bg-white text-center">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-2xl font-bold text-[#0B1C3F] mb-3">Need Refund Assistance?</h2>
            <p class="text-gray-600 mb-6">Contact us with your request details and we will review your refund query promptly.</p>
            <a href="/contact" class="inline-flex items-center bg-[#0B1C3F] text-white px-8 py-4 rounded-full font-bold transition shadow-sm hover:bg-blue-900">
                <span class="text-2xl mr-3">📩</span> Contact Us
            </a>
        </div>
    </section>
@endsection