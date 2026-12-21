{{-- Closing contact band. @param string $title  @param string $text --}}
<section class="border-t border-rule bg-white">
    <div class="wrap flex flex-col items-start justify-between gap-8 py-14 md:flex-row md:items-center">
        <div>
            <h2 class="t-section">{{ $title }}</h2>
            <p class="mt-3 max-w-xl muted">{{ $text }}</p>
        </div>
        <div class="flex shrink-0 flex-col gap-3 sm:flex-row">
            <a href="/contact#contact-form" class="btn btn-ink">Ask for a free consultation</a>
            <a href="tel:{{ config('site.phone') }}" class="btn btn-line"><i class="fa-solid fa-phone text-sm" aria-hidden="true"></i> {{ config('site.phone_display') }}</a>
        </div>
    </div>
</section>
