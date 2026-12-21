@extends('layouts.app')

@section('title', 'Trademark Registration Online in India | Register Brand Name, Logo & Business Name')
@section('description', 'Register your brand name, logo, slogan, or business trademark online in India with expert trademark search, filing, objection handling, and renewal support.')

@section('content')

{{-- Hero: the visitor sees their own brand name carrying a ™ --}}
<section class="relative overflow-hidden">
    <div class="wrap grid items-start gap-12 py-12 md:py-20 lg:grid-cols-[1.15fr_0.85fr] lg:gap-16">
        <div class="lg:pt-6">
            <h1 class="t-hero max-w-[14ch]">Register your brand as a trademark in India</h1>
            <p class="lede mt-6">
                We search, file and follow up on your brand name, logo or slogan, so you can put a ™ on it this week. Filing help starts at ₹699.
            </p>

            <div class="mt-10 rounded-xl border border-rule bg-white p-5 sm:p-6">
                <label for="brand-preview-input" class="text-sm font-semibold text-ink">See your brand with a ™</label>
                <input id="brand-preview-input" type="text" maxlength="28" autocomplete="off" spellcheck="false"
                    class="field mt-2" placeholder="Type your brand name">
                <p class="mt-6 overflow-hidden font-display font-bold leading-[1.05] text-ink" style="font-size: clamp(2.25rem, 6vw, 4.5rem); letter-spacing: -0.04em;" aria-live="polite">
                    <span id="brand-preview-name" class="break-words">YourBrand</span><sup class="ml-1 align-super text-saffron-deep" style="font-size: 0.38em;">™</sup>
                </p>
                <p class="mt-4 text-[0.9375rem] text-ink-soft">
                    You can use ™ as soon as your application is filed. The ® follows once the Trade Marks Registry approves it.
                </p>
            </div>
        </div>

        <div id="apply" class="lg:sticky lg:top-28">
            @include('partials.lead-form', [
                'category' => 'TRADEMARK_REGISTRATION',
                'service' => 'Trademark registration',
                'price' => '₹699',
                'cta' => 'Start my application',
            ])
            <p class="mt-5 flex items-center justify-center gap-2 text-sm text-ink-soft">
                <i class="fa-solid fa-user-check text-seal" aria-hidden="true"></i>
                Trusted by 10,000+ clients across India
            </p>
        </div>
    </div>
</section>

{{-- What can be registered: shown as specimens, the way a mark appears in the registry --}}
<section class="border-y border-rule bg-white">
    <div class="wrap py-16 md:py-20">
        <h2 class="t-section max-w-xl">What you can protect</h2>
        <div class="mt-10 grid gap-10 md:grid-cols-3 md:gap-0 md:divide-x md:divide-rule">
            <div class="md:pr-8">
                <p class="font-display text-3xl font-bold tracking-tight text-ink">Nimbu &amp; Co.<sup class="text-base text-saffron-deep">™</sup></p>
                <h3 class="mt-5 font-sans text-lg font-semibold tracking-normal">Brand or business name</h3>
                <p class="mt-1.5 muted">The name customers ask for. Registering it stops others trading under the same or a confusingly similar name.</p>
            </div>
            <div class="md:px-8">
                <div class="flex h-[2.25rem] items-center gap-2" aria-hidden="true">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-ink font-display text-sm font-bold text-saffron">N</span>
                    <span class="h-9 w-9 rotate-45 rounded-sm border-[3px] border-ink"></span>
                </div>
                <h3 class="mt-5 font-sans text-lg font-semibold tracking-normal">Logo or symbol</h3>
                <p class="mt-1.5 muted">Your logo as a device mark, protected in the exact form you use it on packaging, signage and online.</p>
            </div>
            <div class="md:pl-8">
                <p class="font-display text-xl font-medium leading-[2.25rem] text-ink">“Fresh from the first squeeze”</p>
                <h3 class="mt-5 font-sans text-lg font-semibold tracking-normal">Slogan or tagline</h3>
                <p class="mt-1.5 muted">A distinctive line tied to your brand can be registered too, as long as it is not a plain description.</p>
            </div>
        </div>
    </div>
</section>

{{-- The process is a real sequence, so it is numbered --}}
<section>
    <div class="wrap py-16 md:py-24">
        <div class="grid gap-6 md:grid-cols-[1fr_1.6fr] md:gap-16">
            <div>
                <h2 class="t-section">How registration works</h2>
                <p class="mt-4 muted max-w-sm">Four steps, handled online. Your part is sending a few documents; we take care of the rest.</p>
            </div>
            <ol class="border-t border-rule">
                @foreach([
                    ['Trademark search', 'We check the registry for existing marks that clash with yours and tell you how strong your name is.'],
                    ['Document collection', 'You send your Aadhaar, PAN and logo over WhatsApp or email. We pick the right class for your goods or services.'],
                    ['Application filing', 'We prepare and file your application with the Trade Marks Registry under your name.'],
                    ['TM application number', 'You receive your application number and can start using ™ with your brand straight away.'],
                ] as $i => [$title, $text])
                    <li class="grid grid-cols-[3rem_1fr] gap-4 border-b border-rule py-6">
                        <span class="font-display text-2xl font-bold text-saffron-deep">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-sans text-lg font-semibold tracking-normal">{{ $title }}</h3>
                            <p class="mt-1 muted">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- Documents and reasons --}}
<section class="bg-white border-y border-rule">
    <div class="wrap grid gap-14 py-16 md:grid-cols-2 md:gap-20 md:py-24">
        <div>
            <h2 class="t-section">Keep these ready</h2>
            <p class="mt-4 muted">Five things are all we need to file a trademark for an individual or sole proprietor.</p>
            <ul class="ticks mt-8 text-lg">
                <li>Aadhaar card</li>
                <li>PAN card</li>
                <li>Your brand name</li>
                <li>Logo, if you have one</li>
                <li>Mobile number and email address</li>
            </ul>
        </div>
        <div>
            <h2 class="t-section">Why register at all</h2>
            <dl class="mt-8 space-y-6">
                <div>
                    <dt class="font-semibold text-ink">Exclusive rights across India</dt>
                    <dd class="mt-1 muted">A registered mark gives you the sole right to use it for your class of goods or services nationwide.</dd>
                </div>
                <div>
                    <dt class="font-semibold text-ink">A way to stop copycats</dt>
                    <dd class="mt-1 muted">You can take action against anyone using your name or logo without permission.</dd>
                </div>
                <div>
                    <dt class="font-semibold text-ink">Customer trust</dt>
                    <dd class="mt-1 muted">The ™ and ® symbols show buyers your brand is established and protected.</dd>
                </div>
                <div>
                    <dt class="font-semibold text-ink">An asset you own</dt>
                    <dd class="mt-1 muted">A trademark can be licensed, franchised or sold, and adds to the value of your business.</dd>
                </div>
            </dl>
        </div>
    </div>
</section>

{{-- One real client voice --}}
<section>
    <div class="wrap py-16 md:py-24">
        <figure class="max-w-3xl">
            <blockquote class="font-display font-medium leading-snug text-ink" style="font-size: clamp(1.375rem, 2.6vw, 1.875rem); letter-spacing: -0.015em;">
                “These people are real and trustworthy. When I contacted them, I was wondering what kind of people they are, but their response is very good and the process is completed very quickly and you get your certificate.”
            </blockquote>
            <figcaption class="mt-6 flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-saffron-wash font-display font-bold text-saffron-deep">R</span>
                <span>
                    <span class="block font-semibold text-ink">Ruby Dubey</span>
                    <span class="block text-sm text-ink-soft">Trademark client</span>
                </span>
            </figcaption>
        </figure>
    </div>
</section>

{{-- Closing call to action --}}
<section class="bg-ink">
    <div class="wrap flex flex-col items-start justify-between gap-8 py-14 md:flex-row md:items-center md:py-16">
        <div>
            <h2 class="t-section text-white">File your trademark before someone else does.</h2>
            <p class="mt-3 max-w-xl text-white/75">Share three details and we call you back to start your application.</p>
        </div>
        <a href="#apply" class="btn btn-action btn-lg shrink-0">Start my application</a>
    </div>
</section>
@endsection

@section('bodyscript')
<script>
    (function () {
        const input = document.getElementById('brand-preview-input');
        const out = document.getElementById('brand-preview-name');
        if (!input || !out) return;
        input.addEventListener('input', function () {
            const value = input.value.trim();
            out.textContent = value.length ? value : 'YourBrand';
        });
    })();
</script>
@endsection
