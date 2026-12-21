@php
    $nav = [
        ['label' => 'Trademark', 'href' => '/trademark#trademark-form', 'match' => 'trademark'],
        ['label' => 'Copyright', 'href' => '/copyright#copyright-form', 'match' => 'copyright'],
        ['label' => 'GST', 'href' => '/gst-registration#gst-form', 'match' => 'gst-registration'],
        ['label' => 'About', 'href' => '/about', 'match' => 'about'],
        ['label' => 'Contact', 'href' => '/contact#contact-form', 'match' => 'contact'],
    ];
@endphp
<header class="sticky top-0 z-50 border-b border-rule bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/85">
    <nav class="wrap flex h-18 items-center justify-between gap-6 md:h-20" aria-label="Main">
        <a href="/" class="flex shrink-0 items-center" aria-label="Trademarkapply home">
            <img src="{{ Vite::asset('resources/images/logo.jpeg') }}" alt="Trademarkapply" class="h-12 w-auto md:h-14">
        </a>

        <ul class="hidden items-center gap-1 lg:flex">
            @foreach($nav as $item)
                @php $active = request()->is($item['match']); @endphp
                <li>
                    <a href="{{ $item['href'] }}"
                        @if($active) aria-current="page" @endif
                        class="relative rounded-md px-3 py-2 text-[0.9375rem] font-semibold transition-colors {{ $active ? 'text-ink' : 'text-ink-soft hover:text-ink' }}">
                        {{ $item['label'] }}
                        @if($active)
                            <span class="absolute inset-x-3 -bottom-[1.3rem] h-[3px] rounded-full bg-saffron" aria-hidden="true"></span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="hidden items-center gap-5 lg:flex">
            <a href="tel:+917605890360" class="text-right leading-tight">
                <span class="block text-xs text-ink-soft">Mon to Sat, 11am to 8pm</span>
                <span class="block font-semibold text-ink">+91 76058 90360</span>
            </a>
            <a href="/trademark#trademark-form" class="btn btn-action">Apply now</a>
        </div>

        <button id="mobile-menu-btn" type="button" class="-mr-2 rounded-lg p-2 text-ink lg:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h10" />
            </svg>
        </button>
    </nav>

    <div id="mobile-menu" class="hidden border-t border-rule bg-white lg:hidden">
        <ul class="wrap py-3">
            <li><a href="/" class="block border-b border-rule py-3.5 font-semibold text-ink">Home</a></li>
            @foreach($nav as $item)
                <li><a href="{{ $item['href'] }}" class="block border-b border-rule py-3.5 font-semibold text-ink">{{ $item['label'] }}</a></li>
            @endforeach
        </ul>
        <div class="wrap flex flex-col gap-3 pb-6">
            <a href="/trademark#trademark-form" class="btn btn-action btn-lg">Apply now</a>
            <a href="tel:+917605890360" class="btn btn-line">Call +91 76058 90360</a>
        </div>
    </div>
</header>

<script>
    (function () {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        btn.addEventListener('click', function () {
            const open = menu.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', String(open));
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        });
    })();
</script>
