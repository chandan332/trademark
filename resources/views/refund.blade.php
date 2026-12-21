@extends('layouts.app')

@section('title', 'Refund Policy - Trademarkapply')
@section('description', 'Review Trademark Apply’s refund policy for trademark and copyright services, including eligibility, timelines, and support for refund requests.')

@section('content')
@include('partials.service-head', [
    'title' => 'Refund Policy',
    'lede' => 'Understand our refund process for trademark and copyright services before you request support.',
])

<section>
    <div class="wrap grid gap-12 py-12 md:grid-cols-[16rem_1fr] md:gap-16 md:py-16">
        <div>
            <h2 class="t-sub">Clear Refund Guidelines</h2>
            <p class="mt-3 text-[0.9375rem] muted">Trademarkapply reviews each refund request individually based on the service status, the information provided, and the applicable terms of the service purchased.</p>
        </div>
        <article class="legal">
            <p>
            At <strong>Trademarkapply</strong>, customer satisfaction is important to us. This Refund Policy explains how refund requests are handled for the services offered through our website.
            </p>
            <h2>Refund Requests</h2>
            <p>
            If you believe you are eligible for a refund, please contact our support team with your application details and the reason for your request.
            </p>
            <p>
            <strong>Email:</strong> <a href="mailto:info@trademarkapply.in">info@trademarkapply.in</a>
            </p>
            <p>
            Our team will review your request and respond within a reasonable time.
            </p>
            <h2>Review Process</h2>
            <p>
            Each refund request is reviewed individually based on the service status, information provided and the applicable terms of the purchased service.
            </p>
            <h2>Non-Refundable Situations</h2>
            <p>
            Refunds may not be available after a service has been initiated, documents have been processed, or an application has been prepared or submitted.
            </p>
            <h2>Contact for Refund Assistance</h2>
            <p>
            For any refund-related questions or requests, please contact us:
            </p>
            <div class="legal-card">
            <h3>Trademarkapply</h3>
            <ul>
            <li><a href="mailto:info@trademarkapply.in">info@trademarkapply.in</a>
            </li>
            <li><a href="tel:+917605890360">+91 7605890360</a>
            </li>
            </ul>
            </div>
            <p>
            <strong>Note:</strong> Refund decisions are made in accordance with this policy and the terms applicable to the service purchased.
            </p>
        </article>
    </div>
</section>

@include('partials.help-band', [
    'title' => 'Need Refund Assistance?',
    'text' => 'Contact us with your request details and we will review your refund query promptly.',
])
@endsection
