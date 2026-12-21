@extends('layouts.app')

@section('title', 'Privacy Policy - Trademarkapply')
@section('description', 'Read the Trademark Apply privacy policy for how your personal data is collected, used, and protected when you request trademark services online.')

@section('content')
@include('partials.service-head', [
    'title' => 'Privacy Policy',
    'lede' => 'How trademarkapply collects, uses, and protects your personal information when you request trademark services online.',
])

<section>
    <div class="wrap grid gap-12 py-12 md:grid-cols-[16rem_1fr] md:gap-16 md:py-16">
        <div>
            <h2 class="t-sub">Your Privacy Matters</h2>
            <p class="mt-3 text-[0.9375rem] muted">We are committed to protecting the personal information you share with us through our website, contact form, and trademark registration service requests.</p>
        </div>
        <article class="legal">
            <p>
            At <strong>Trademarkapply</strong>, we value your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use and safeguard the information you share with us through our website.
            </p>
            <h2>1. Information We Collect</h2>
            <p>We may collect the following information:</p>
            <ul>
            <li>Full Name</li>
            <li>Mobile Number</li>
            <li>Email Address</li>
            <li>State</li>
            <li>Information submitted through our application forms</li>
            </ul>
            <h2>2. How We Use Your Information</h2>
            <p>Your information may be used to:</p>
            <ul>
            <li>Process your service request</li>
            <li>Contact you regarding your application</li>
            <li>Respond to your queries</li>
            <li>Improve our services and customer support</li>
            <li>Send important service-related updates</li>
            </ul>
            <h2>3. Information Sharing</h2>
            <p>
            We do not sell or rent your personal information to third parties. Information may be shared only when required for providing our services or to comply with applicable legal requirements.
            </p>
            <h2>4. Data Security</h2>
            <p>
            We take reasonable measures to protect your personal information from unauthorized access, misuse or disclosure.
            </p>
            <h2>5. Cookies</h2>
            <p>
            Our website may use cookies to improve website performance and enhance your browsing experience.
            </p>
            <h2>6. Third-Party Links</h2>
            <p>
            Our website may contain links to third-party websites. We are not responsible for the privacy practices or content of those websites.
            </p>
            <h2>7. Policy Updates</h2>
            <p>
            We may update this Privacy Policy from time to time. Any changes will be published on this page with the updated effective date.
            </p>
            <h2>8. Contact Us</h2>
            <p>
            If you have any questions regarding this Privacy Policy, please contact us.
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
        </article>
    </div>
</section>

@include('partials.help-band', [
    'title' => 'Need Help With Your Privacy Questions?',
    'text' => 'Contact our team if you need clarification about how your information is handled.',
])
@endsection
