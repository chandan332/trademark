@extends('layouts.app')

@section('title', 'About Us - Trademark Apply')
@section('description', 'Learn about Trademark Apply’s expert trademark registration services in India for startups, businesses, and individuals protecting their brand identity.')

@section('content')
@include('partials.service-head', [
    'title' => 'We help Indian businesses own their brand',
    'crumb' => 'About',
    'lede' => 'Trademarkapply helps individuals, startups and businesses protect their brand identity through professional trademark registration support.',
])

<section>
    <div class="wrap grid gap-14 py-14 md:grid-cols-[1.4fr_1fr] md:gap-20 md:py-20">
        <div class="max-w-2xl space-y-5 text-lg leading-relaxed text-ink-soft">
            <p class="font-display text-[1.5rem] font-medium leading-snug text-ink" style="letter-spacing: -0.015em;">
                We believe every brand deserves legal protection, and that getting it should not feel complicated.
            </p>
            <p>Trademarkapply is committed to making trademark registration simple, transparent and accessible for startups, entrepreneurs and established businesses.</p>
            <p>From trademark search and filing to objection handling and renewal guidance, our team supports clients at every stage of the brand protection journey, with reliable guidance and dedicated support from application to filing.</p>
            <p>Whether you are starting a new business or securing an existing brand, we are here to help you take the next step towards protecting your identity.</p>
        </div>

        <div>
            <h2 class="t-sub">What we help with</h2>
            <ul class="ticks mt-5">
                <li>Trademark registration for new and existing brands</li>
                <li>Brand name and logo protection</li>
                <li>Trademark objections and renewals</li>
                <li>Copyright and GST registration</li>
            </ul>

            <h2 class="t-sub mt-12">How we work</h2>
            <ul class="ticks mt-5">
                <li>Simple, transparent process</li>
                <li>Secure, fully online application</li>
                <li>Dedicated customer support</li>
                <li>Customer-focused approach</li>
            </ul>
        </div>
    </div>
</section>

<section class="bg-ink">
    <div class="wrap flex flex-col items-start justify-between gap-8 py-14 md:flex-row md:items-center">
        <div>
            <h2 class="t-section text-white">Ready to protect your brand?</h2>
            <p class="mt-3 max-w-xl text-white/75">Speak to our team for trademark registration support tailored to your business.</p>
        </div>
        <a href="/contact#contact-form" class="btn btn-action btn-lg shrink-0">Ask for a free consultation</a>
    </div>
</section>
@endsection
