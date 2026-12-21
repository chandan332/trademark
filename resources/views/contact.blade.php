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
                    <dd><a href="tel:+917605890360" class="link font-semibold">+91 76058 90360</a></dd>
                </div>
                <div class="grid gap-1 border-b border-rule py-5 sm:grid-cols-[12rem_1fr]">
                    <dt class="text-ink-soft">Email</dt>
                    <dd><a href="mailto:info@trademarkapply.in" class="link font-semibold">info@trademarkapply.in</a></dd>
                </div>
                <div class="grid gap-1 border-b border-rule py-5 sm:grid-cols-[12rem_1fr]">
                    <dt class="text-ink-soft">Office</dt>
                    <dd class="font-semibold text-ink">8/5 Mominpore Road, Kolkata 700023, West Bengal</dd>
                </div>
                <div class="grid gap-1 border-b border-rule py-5 sm:grid-cols-[12rem_1fr]">
                    <dt class="text-ink-soft">Working hours</dt>
                    <dd class="font-semibold text-ink">Monday to Saturday, 11:00 AM to 8:00 PM</dd>
                </div>
            </dl>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                <a href="https://wa.me/917605890360" target="_blank" rel="noopener noreferrer nofollow" class="btn btn-ink">
                    <i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> Chat on WhatsApp
                </a>
                <a href="mailto:info@trademarkapply.in" class="btn btn-line">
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
