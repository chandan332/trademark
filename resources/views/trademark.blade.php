@extends('layouts.app')

@section('title', 'Trademark Registration')
@section('description', 'Apply for trademark registration online in India for your brand name, logo, or slogan. Fast filing support, search, objections, and renewal services.')

@section('content')
@include('partials.service-head', [
    'title' => 'Trademark registration in India',
    'crumb' => 'Trademark registration',
    'lede' => 'Protect your brand name, logo, slogan and business identity with expert trademark filing support in India.',
    'facts' => [
        'Professional fee' => '₹699',
        'Covers' => 'Search, filing and follow-up',
        'Process' => '100% online',
    ],
])

<section id="trademark-form" class="scroll-mt-24">
    <div class="wrap grid gap-12 py-12 md:py-16 lg:grid-cols-[1fr_24rem] lg:gap-16">

        <div class="order-2 lg:order-1">
            <h2 class="t-section">Trademark registration made simple</h2>
            <div class="mt-5 max-w-2xl space-y-4 muted">
                <p>Registering a trademark helps protect your business name, logo and brand identity from misuse. Our team assists you with trademark search, filing, objection support and renewal guidance so you can secure your brand confidently.</p>
                <p>Whether you are a startup, freelancer or established company, trademark registration online in India can strengthen your market presence and improve brand trust.</p>
            </div>

            <h2 class="t-section mt-14">What you get with Trademarkapply</h2>
            <ul class="ticks mt-6 text-lg">
                <li>Simple, easy application process</li>
                <li>Expert help with trademark search and filing</li>
                <li>Guidance on objections and renewals</li>
                <li>Transparent pricing, with the fee shown up front</li>
                <li>Dedicated support for businesses across India</li>
                <li>Secure online application</li>
            </ul>

            <div class="mt-14 rounded-lg border-l-4 border-saffron bg-saffron-wash p-5">
                <p class="font-semibold text-ink">About the fee</p>
                <p class="mt-1 text-ink-soft">The application fee covers professional assistance for trademark application filing. Trademark registration is subject to examination and applicable laws by the relevant government authority.</p>
            </div>

            <h2 class="t-section mt-16">Questions people ask</h2>
            <div class="faq mt-6">
                <details>
                    <summary>How long does trademark registration take in India?</summary>
                    <p>The process can take several months depending on examination, objections, and the nature of the mark.</p>
                </details>
                <details>
                    <summary>Can I register a logo or brand name?</summary>
                    <p>Yes, both logos and brand names can be protected through trademark registration when they are distinctive and eligible.</p>
                </details>
                <details>
                    <summary>Do I need a trademark search before filing?</summary>
                    <p>A trademark search is highly recommended to reduce the risk of conflict and improve your chances of successful registration.</p>
                </details>
            </div>
        </div>

        <aside class="order-1 lg:order-2">
            <div class="lg:sticky lg:top-28">
                @include('partials.lead-form', [
                    'category' => 'TRADEMARK_REGISTRATION',
                    'service' => 'Trademark registration',
                    'price' => '₹699',
                    'cta' => 'Get started',
                ])
            </div>
        </aside>
    </div>
</section>

@include('partials.help-band', [
    'title' => 'Need help with your trademark application?',
    'text' => 'Our team can guide you from search to filing and renewal.',
])
@endsection

@section('bodyscript')
<script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "FAQPage",
        "mainEntity": [{
                "@@type": "Question",
                "name": "How long does trademark registration take in India?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "The process can take several months depending on examination, objections, and the nature of the mark."
                }
            },
            {
                "@@type": "Question",
                "name": "Can I register a logo or brand name?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "Yes, both logos and brand names can be protected through trademark registration when they are distinctive and eligible."
                }
            },
            {
                "@@type": "Question",
                "name": "Do I need a trademark search before filing?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "A trademark search is highly recommended to reduce the risk of conflict and improve your chances of successful registration."
                }
            }
        ]
    }
</script>
@endsection
