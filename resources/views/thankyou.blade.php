@extends('layouts.app')

@section('title', 'Thank You - Trademarkapply')
@section('description', 'Your trademark registration inquiry was submitted successfully. Our team will contact you shortly for expert brand protection guidance.')

@section('headscript')
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17374834660"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'AW-17374834660');
</script>
<!-- Event snippet for Submit lead form 1 (1) conversion page -->
<script>
    gtag('event', 'conversion', {
        'send_to': 'AW-17374834660/rVEnCO2c2NMcEOTf-9xA'
    });
</script>
<!-- Event snippet for Submit lead form (7) conversion page -->
<script>
    gtag('event', 'conversion', {
        'send_to': 'AW-17374834660/v9C7CJCd-NYcEOTf-9xA',
        'value': 1.0,
        'currency': 'INR'
    });
</script>
@endsection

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
                window.location.href = "{{ url('/') }}";
            }
        }, 1000);
    });
</script>
@endsection
