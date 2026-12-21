{{-- Dark closing call to action. @param string $title  @param string $text  @param string $href  @param string $label --}}
<section class="bg-ink">
    <div class="wrap flex flex-col items-start justify-between gap-8 py-14 md:flex-row md:items-center md:py-16">
        <div>
            <h2 class="t-section text-white">{{ $title }}</h2>
            <p class="mt-3 max-w-xl text-white/75">{{ $text }}</p>
        </div>
        <a href="{{ $href }}" class="btn btn-action btn-lg shrink-0">{{ $label }}</a>
    </div>
</section>
