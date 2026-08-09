@extends('layouts.app')

@section('title', 'Thank You - Trademarkapply')
@section('description', 'Your trademark registration inquiry was submitted successfully. Our team will contact you shortly for expert brand protection guidance.')

@section('headscript')
    <!-- Google tag (gtag.js) --> 
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17374834660"></script> 
    <script> 
        window.dataLayer = window.dataLayer || [];
        function gtag(){
            dataLayer.push(arguments);
        } 
        gtag('js', new Date()); 
        gtag('config', 'AW-17374834660'); 
    </script>
    <!-- Event snippet for Submit lead form 1 (1) conversion page --> 
    <script> gtag('event', 'conversion', {'send_to': 'AW-17374834660/rVEnCO2c2NMcEOTf-9xA'}); </script>
    <!-- Event snippet for Submit lead form (7) conversion page --> 
    <script> gtag('event', 'conversion', { 'send_to': 'AW-17374834660/v9C7CJCd-NYcEOTf-9xA', 'value': 1.0, 'currency': 'INR' }); </script>
@endsection

@section('content')
    <section class="py-12 md:py-32 px-8 bg-gray-50 min-h-[70vh] flex items-center justify-center">
        <div class="max-w-2xl w-full mx-auto text-center">
            
            <div class="bg-white p-8 md:p-12 rounded-2xl shadow-xl border border-gray-100">
                <!-- Checkmark Icon -->
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-[#0B1C3F] mb-4">Thank You!</h1>
                <p class="text-gray-600 text-lg mb-8">
                    Your application details have been submitted successfully. Our team will contact you shortly to guide you through the next steps.
                </p>

                <div class="p-4 bg-orange-50 rounded-lg border border-orange-100 inline-block">
                    <p class="text-gray-700 text-sm font-semibold">
                        Redirecting to homepage in <span id="countdown" class="text-orange-500 text-lg font-bold">10</span> seconds...
                    </p>
                </div>
            </div>

        </div>
    </section>
@endsection

@section('bodyscript')
    <!-- Countdown JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let timeLeft = 10;
            const countdownElement = document.getElementById('countdown');
            
            const timer = setInterval(function() {
                timeLeft--;
                countdownElement.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    window.location.href = "{{ url('/') }}"; // Change this if your home route is different
                }
            }, 1000);
        });
    </script>
@endsection