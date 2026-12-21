{{-- Admin dialog. Opened by any element with data-open-modal="{id}"; closed by Escape, the backdrop or data-close-modal. --}}
@props(['id', 'title', 'intro' => null])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-ink-deep/50 p-4" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title" data-modal>
    <div class="slip w-full max-w-md">
        <h2 id="{{ $id }}-title" class="t-sub">{{ $title }}</h2>
        @if($intro)
            <p class="mt-1 text-sm text-ink-soft">{{ $intro }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
