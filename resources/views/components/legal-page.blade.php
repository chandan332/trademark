{{-- Shared frame for the privacy, terms and refund pages. The slot holds the policy text. --}}
@props(['title', 'lede', 'asideTitle', 'asideText', 'helpTitle', 'helpText'])

@include('partials.service-head', ['title' => $title, 'lede' => $lede])

<section>
    <div class="wrap grid gap-12 py-12 md:grid-cols-[16rem_1fr] md:gap-16 md:py-16">
        <div>
            <h2 class="t-sub">{{ $asideTitle }}</h2>
            <p class="mt-3 text-[0.9375rem] muted">{{ $asideText }}</p>
        </div>
        <article class="legal">
            {{ $slot }}
        </article>
    </div>
</section>

@include('partials.help-band', ['title' => $helpTitle, 'text' => $helpText])
