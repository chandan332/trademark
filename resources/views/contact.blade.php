@extends('layouts.app')

@section('title', 'Contact Us - Trademarkapply')
@section('description', 'Contact Trademark Apply for trademark registration help in India. Get expert guidance for brand name, logo, and business trademark filing and support.')

@section('content')
@include('partials.service-head', [
    'title' => 'Talk to us about your brand',
    'crumb' => 'Contact',
    'lede' => 'Questions about trademark registration, documents or the application process? Leave your number and we call you back, or reach us directly.',
])

<section id="contact-form" class="scroll-mt-24">
    <div class="wrap grid gap-12 py-12 md:py-16 lg:grid-cols-[1fr_24rem] lg:gap-16">
        <div class="order-2 lg:order-1">
            <h2 class="t-section">Reach us directly</h2>
            <dl class="mt-8 border-t border-rule">
                <div class="grid gap-1 border-b border-rule py-5 sm:grid-cols-[12rem_1fr]">
                    <dt class="text-ink-soft">Phone and WhatsApp</dt>
                    <dd><a href="tel:{{ config('site.phone') }}" class="link font-semibold">{{ config('site.phone_display') }}</a></dd>
                </div>
                <div class="grid gap-1 border-b border-rule py-5 sm:grid-cols-[12rem_1fr]">
                    <dt class="text-ink-soft">Email</dt>
                    <dd><a href="mailto:{{ config('site.email') }}" class="link font-semibold">{{ config('site.email') }}</a></dd>
                </div>
                <div class="grid gap-1 border-b border-rule py-5 sm:grid-cols-[12rem_1fr]">
                    <dt class="text-ink-soft">Office</dt>
                    <dd class="font-semibold text-ink">{{ config('site.address.street') }}, {{ config('site.address.city') }} {{ config('site.address.postcode') }}, {{ config('site.address.region') }}</dd>
                </div>
                <div class="grid gap-1 border-b border-rule py-5 sm:grid-cols-[12rem_1fr]">
                    <dt class="text-ink-soft">Working hours</dt>
                    <dd class="font-semibold text-ink">{{ config('site.hours') }}</dd>
                </div>
            </dl>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                <a href="{{ config('site.whatsapp') }}" target="_blank" rel="noopener noreferrer nofollow" class="btn btn-ink">
                    <i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> Chat on WhatsApp
                </a>
                <a href="mailto:{{ config('site.email') }}" class="btn btn-line">
                    <i class="fa-regular fa-envelope" aria-hidden="true"></i> Write an email
                </a>
            </div>
        </div>

        <aside class="order-1 lg:order-2">
            <div class="lg:sticky lg:top-28">
                @include('partials.lead-form', [
                    'category' => 'CONSULTATION',
                    'service' => 'Free consultation',
                    'price' => null,
                    'cta' => 'Request a call back',
                    'note' => 'We call you back within working hours.',
                ])
            </div>
        </aside>
    </div>
</section>
@endsection
