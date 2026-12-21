@extends('layouts.app')

@section('title', 'Copyright Registration')
@section('description', 'Register copyright online in India with expert support for literary, artistic, and creative works. Protect your original content with professional guidance.')

@section('content')
@include('partials.service-head', [
    'title' => 'Copyright registration in India',
    'crumb' => 'Copyright registration',
    'lede' => 'Protect your literary, artistic and creative work with professional copyright registration support in India.',
    'facts' => [
        'Professional fee' => '₹2,499',
        'For' => 'Books, music, art, software and more',
        'Process' => '100% online',
    ],
])

<section id="copyright-form" class="scroll-mt-24">
    <div class="wrap grid gap-12 py-12 md:py-16 lg:grid-cols-[1fr_24rem] lg:gap-16">

        <div class="order-2 lg:order-1">
            <h2 class="t-section">Protect your creative work</h2>
            <div class="mt-5 max-w-2xl space-y-4 muted">
                <p>Copyright registration helps establish a formal record of ownership for original literary, artistic, musical and other creative works. It can strengthen your legal position and make your work easier to protect commercially.</p>
                <p>Our team provides guided support for copyright registration online in India so creators can focus on their work while we assist with the application process.</p>
            </div>

            <div class="mt-14 grid gap-12 md:grid-cols-2">
                <div>
                    <h2 class="t-sub">Why register your copyright</h2>
                    <ul class="ticks mt-5">
                        <li>Establish clear ownership of your creative work</li>
                        <li>Support your brand and content business</li>
                        <li>Professional guidance through the registration process</li>
                        <li>Dedicated support from application to submission</li>
                    </ul>
                </div>
                <div>
                    <h2 class="t-sub">What you get with Trademarkapply</h2>
                    <ul class="ticks mt-5">
                        <li>Professional copyright registration assistance</li>
                        <li>Simple, hassle-free process</li>
                        <li>Secure online application</li>
                        <li>Transparent pricing</li>
                        <li>Dedicated customer support</li>
                    </ul>
                </div>
            </div>

            <div class="mt-14 rounded-lg border-l-4 border-saffron bg-saffron-wash p-5">
                <p class="font-semibold text-ink">About the fee</p>
                <p class="mt-1 text-ink-soft">The displayed fee is for the service package offered by Trademarkapply. Copyright registration is processed in accordance with applicable laws and the requirements of the relevant government authority. Acceptance or registration is subject to official examination and applicable procedures.</p>
            </div>

            <h2 class="t-section mt-16">Questions people ask</h2>
            <div class="faq mt-6">
                <details>
                    <summary>What works can be protected by copyright?</summary>
                    <p>Original literary, artistic, musical, and other creative works may be eligible for copyright protection.</p>
                </details>
                <details>
                    <summary>Is copyright registration mandatory?</summary>
                    <p>Copyright protection exists automatically for eligible works, but registration can strengthen ownership proof and support enforcement.</p>
                </details>
            </div>
        </div>

        <aside class="order-1 lg:order-2">
            <div class="lg:sticky lg:top-28">
                @include('partials.lead-form', [
                    'category' => 'COPYRIGHT_REGISTRATION',
                    'service' => 'Copyright registration',
                    'price' => '₹2,499',
                    'cta' => 'Get started',
                ])
            </div>
        </aside>
    </div>
</section>

@include('partials.help-band', [
    'title' => 'Need help with copyright protection?',
    'text' => 'Get professional support for copyright registration and protect your creative work with confidence.',
])
@endsection

@section('bodyscript')
<script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "FAQPage",
        "mainEntity": [{
                "@@type": "Question",
                "name": "What works can be protected by copyright?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "Original literary, artistic, musical, and other creative works may be eligible for copyright protection."
                }
            },
            {
                "@@type": "Question",
                "name": "Is copyright registration mandatory?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "Copyright protection exists automatically for eligible works, but registration can strengthen ownership proof and support enforcement."
                }
            }
        ]
    }
</script>
@endsection
