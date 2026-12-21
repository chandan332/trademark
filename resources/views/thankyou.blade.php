@extends('layouts.app')

@section('title', 'Thank You - Trademarkapply')
@section('description', 'Your trademark registration inquiry was submitted successfully. Our team will contact you shortly for expert brand protection guidance.')

@section('robots', 'noindex, nofollow')

@section('content')
<section>
    <div class="wrap py-16 md:py-24">
        <div class="slip mx-auto max-w-xl text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-seal-wash text-seal">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <h1 class="t-page mt-6">Application received</h1>
            <p class="mx-auto mt-4 max-w-md muted">
                Your details have been submitted. Our team will call you shortly to guide you through the next steps.
            </p>

            <div class="mt-8 border-t border-dashed border-rule pt-6">
                <p class="text-sm text-ink-soft">
                    Taking you to the home page in <span id="countdown" class="font-semibold text-ink">10</span> seconds.
                </p>
                <a href="{{ url('/') }}" class="link mt-3 inline-block text-sm font-semibold">Go now</a>
            </div>
        </div>
    </div>
</section>
@endsection

{{-- Ad conversions. gtag is loaded by the layout; this page is only shown after a form submission. --}}
@section('bodyscript')
<script>
    gtag('event', 'conversion', { send_to: @js(config('site.google_ads_id') . '/rVEnCO2c2NMcEOTf-9xA') });
    gtag('event', 'conversion', { send_to: @js(config('site.google_ads_id') . '/v9C7CJCd-NYcEOTf-9xA'), value: 1.0, currency: 'INR' });

    (function () {
        const countdown = document.getElementById('countdown');
        let timeLeft = 10;
        const timer = setInterval(function () {
            countdown.textContent = --timeLeft;
            if (timeLeft <= 0) {
                clearInterval(timer);
                window.location.href = @js(url('/'));
            }
        }, 1000);
    })();
</script>
@endsection
