@extends('layouts.app')

@section('title', 'Refund Policy - Trademarkapply')
@section('description', 'Review Trademark Apply’s refund policy for trademark and copyright services, including eligibility, timelines, and support for refund requests.')

@section('content')
<x-legal-page
    title="Refund Policy"
    lede="Understand our refund process for trademark and copyright services before you request support."
    aside-title="Clear Refund Guidelines"
    aside-text="Trademarkapply reviews each refund request individually based on the service status, the information provided, and the applicable terms of the service purchased."
    help-title="Need Refund Assistance?"
    help-text="Contact us with your request details and we will review your refund query promptly."
>
            <p>
            At <strong>Trademarkapply</strong>, customer satisfaction is important to us. This Refund Policy explains how refund requests are handled for the services offered through our website.
            </p>
            <h2>Refund Requests</h2>
            <p>
            If you believe you are eligible for a refund, please contact our support team with your application details and the reason for your request.
            </p>
            <p>
            <strong>Email:</strong> <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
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
            @include('partials.contact-card')
            <p>
            <strong>Note:</strong> Refund decisions are made in accordance with this policy and the terms applicable to the service purchased.
            </p>
</x-legal-page>
@endsection
