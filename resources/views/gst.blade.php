@extends('layouts.app')

@section('title', 'GST Registration in India | Apply for GST Online')
@section('description', 'Apply for GST registration online in India with expert guidance for businesses, proprietors, and individuals. Get help with documents, filing support, and registration steps.')

@section('content')
@include('partials.service-head', [
    'title' => 'GST registration in India',
    'crumb' => 'GST registration',
    'lede' => 'Get professional help with GST registration, documentation and application support for your business.',
    'facts' => [
        'Professional fee' => '₹599',
        'For' => 'Proprietors, partnerships and companies',
        'Support' => 'PAN India',
    ],
])

<section id="gst-form" class="scroll-mt-24">
    <div class="wrap grid gap-12 py-12 md:py-16 lg:grid-cols-[1fr_24rem] lg:gap-16">

        <div class="order-2 lg:order-1">
            <h2 class="t-section">GST registration made simple</h2>
            <div class="mt-5 max-w-2xl space-y-4 muted">
                <p>GST registration helps businesses comply with tax requirements and obtain a GSTIN for eligible operations. Our team provides clear guidance so you can complete the process with confidence.</p>
                <p>Whether you are a sole proprietor, partnership or growing company, we help you understand the requirements and complete the application with clear guidance. Our aim is to make GST registration simple, convenient and transparent.</p>
            </div>

            <h2 class="t-section mt-14">Why GST registration</h2>
            <ul class="ticks mt-6 text-lg">
                <li>Helps businesses meet applicable GST requirements</li>
                <li>Provides a GSTIN for eligible businesses</li>
                <li>Supports compliant business operations</li>
                <li>Useful for businesses dealing with taxable supplies</li>
                <li>Helps maintain proper tax records</li>
            </ul>

            <h2 class="t-section mt-16">How it works</h2>
            <ol class="mt-6 border-t border-rule">
                @foreach([
                    ['Share your details', 'Provide your basic business and contact information.'],
                    ['Document collection', 'Submit the documents required for your application.'],
                    ['Application preparation', 'Our team assists with preparing the registration application.'],
                    ['Application submission', 'The application is submitted through the applicable GST process.'],
                    ['GSTIN', 'Once approved by the relevant authority, the GSTIN is issued.'],
                ] as $i => [$title, $text])
                    <li class="grid grid-cols-[2.5rem_1fr] gap-4 border-b border-rule py-5">
                        <span class="font-display text-xl font-bold text-saffron-deep">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-sans text-lg font-semibold tracking-normal">{{ $title }}</h3>
                            <p class="mt-1 muted">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="mt-16 grid gap-12 md:grid-cols-2">
                <div>
                    <h2 class="t-sub">Documents generally required</h2>
                    <ul class="ticks mt-5">
                        <li>PAN card</li>
                        <li>Aadhaar card</li>
                        <li>Business or entity details</li>
                        <li>Address proof</li>
                        <li>Bank account details, where applicable</li>
                        <li>Photograph, where applicable</li>
                    </ul>
                </div>
                <div>
                    <h2 class="t-sub">Why choose Trademarkapply</h2>
                    <ul class="ticks mt-5">
                        <li>Professional assistance</li>
                        <li>Simple, transparent process</li>
                        <li>Online assistance with PAN India support</li>
                        <li>Dedicated customer assistance</li>
                        <li>Clear communication from start to submission</li>
                    </ul>
                </div>
            </div>

            <h2 class="t-section mt-16">Questions people ask</h2>
            <div class="faq mt-6">
                <details>
                    <summary>Who needs GST registration?</summary>
                    <p>Businesses and individuals meeting the applicable eligibility criteria may need GST registration for taxable supplies.</p>
                </details>
                <details>
                    <summary>What documents are generally required?</summary>
                    <p>Commonly required documents include PAN, Aadhaar, business details, address proof, and bank account details where applicable.</p>
                </details>
                <details>
                    <summary>Is GST registration guaranteed after applying?</summary>
                    <p>No, approval depends on the information provided and the applicable process followed by the relevant authority.</p>
                </details>
            </div>

            <div class="mt-12 rounded-lg border-l-4 border-saffron bg-saffron-wash p-5">
                <p class="font-semibold text-ink">Important disclaimer</p>
                <p class="mt-1 text-ink-soft">Trademarkapply is a private consultancy and is not affiliated with the Government of India or any government department. GST registration is subject to applicable laws, eligibility requirements and approval by the relevant government authority. Submitting an application does not guarantee registration.</p>
            </div>
        </div>

        <aside class="order-1 lg:order-2">
            <div class="lg:sticky lg:top-28">
                @include('partials.lead-form', [
                    'category' => 'GST_REGISTRATION',
                    'service' => 'GST registration',
                    'price' => '₹599',
                    'cta' => 'Apply now',
                ])
            </div>
        </aside>
    </div>
</section>

@include('partials.help-band', [
    'title' => 'Need help with GST registration?',
    'text' => 'Get expert support for your GST registration application and move forward with confidence.',
])
@endsection

@section('bodyscript')
<script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "FAQPage",
        "mainEntity": [{
                "@@type": "Question",
                "name": "Who needs GST registration?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "Businesses and individuals meeting the applicable eligibility criteria may need GST registration for taxable supplies."
                }
            },
            {
                "@@type": "Question",
                "name": "What documents are generally required?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "Commonly required documents include PAN, Aadhaar, business details, address proof, and bank account details where applicable."
                }
            },
            {
                "@@type": "Question",
                "name": "Is GST registration guaranteed after applying?",
                "acceptedAnswer": {
                    "@@type": "Answer",
                    "text": "No, approval depends on the information provided and the applicable process followed by the relevant authority."
                }
            }
        ]
    }
</script>
@endsection
