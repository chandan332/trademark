@extends('layouts.app')

@section('title', 'Terms & Conditions - Trademarkapply')
@section('description', 'Read the Trademark Apply terms and conditions before using our trademark registration services in India.')

@section('content')
<x-legal-page
    title="Terms & Conditions"
    lede="Please read these terms carefully before submitting a trademark or copyright service request through Trademarkapply."
    aside-title="Using Our Services Responsibly"
    aside-text="These terms explain how our trademark and copyright support services are provided, how client information is handled, and what to expect when submitting an application request."
    help-title="Questions About Our Terms?"
    help-text="Reach out to our team for guidance before using our services."
>
            <p>
            Welcome to <strong>Trademarkapply</strong>. By accessing or using our website and services, you agree to the following Terms & Conditions. Please read them carefully before submitting any application.
            </p>
            <h2>1. Our Services</h2>
            <p>
            Trademarkapply provides professional assistance for trademark registration applications and related support services. We are a private service provider and not a government authority.
            </p>
            <h2>2. Information Provided by You</h2>
            <p>
            You agree to provide accurate and complete information while submitting any application. Incorrect or incomplete details may affect the processing of your request.
            </p>
            <h2>3. Application Process</h2>
            <p>
            Submission of an application through our website does not guarantee trademark registration. All applications are processed in accordance with applicable laws and are subject to examination by the relevant government authority.
            </p>
            <h2>4. Fees & Payments</h2>
            <p>
            The fees displayed on our website are for the services offered by Trademarkapply unless otherwise stated. Any applicable government fees, if required, will be communicated separately.
            </p>
            <h2>5. Communication</h2>
            <p>
            By submitting your details, you authorize us to contact you via phone, email or WhatsApp regarding your application or related services.
            </p>
            <h2>6. Intellectual Property</h2>
            <p>
            All content, logos, graphics and materials available on this website are the property of Trademarkapply unless otherwise stated. Unauthorized copying, reproduction or distribution is prohibited.
            </p>
            <h2>7. Limitation of Liability</h2>
            <p>
            We are not responsible for delays, decisions or actions taken by any government authority during the trademark application process.
            </p>
            <h2>8. Changes to These Terms</h2>
            <p>
            We may update these Terms & Conditions at any time. The latest version will always be available on this website.
            </p>
            <h2>9. Contact Us</h2>
            <p>
            If you have any questions regarding these Terms & Conditions, please contact us.
            </p>
            @include('partials.contact-card')
</x-legal-page>
@endsection
