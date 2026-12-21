{{--
    Header for service and info pages.
    @param string $title
    @param string $lede
    @param array  $facts  Optional [label => value] pairs shown beside the title
--}}
<section class="page-head">
    <div class="wrap py-12 md:py-16">
        <nav aria-label="Breadcrumb" class="text-sm text-ink-soft">
            <a href="/" class="hover:text-ink">Home</a>
            <span class="mx-2 text-ink-faint" aria-hidden="true">/</span>
            <span class="text-ink">{{ $crumb ?? $title }}</span>
        </nav>
        <h1 class="t-page mt-4 max-w-[20ch]">{{ $title }}</h1>
        <p class="lede mt-5">{{ $lede }}</p>
        @if(!empty($facts))
            <dl class="mt-8 flex flex-wrap gap-x-10 gap-y-4">
                @foreach($facts as $label => $value)
                    <div>
                        <dt class="text-sm text-ink-soft">{{ $label }}</dt>
                        <dd class="mt-0.5 font-semibold text-ink">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif
    </div>
</section>
