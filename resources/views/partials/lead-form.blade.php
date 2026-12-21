{{--
    Application slip. Posts to /lead.
    @param string $category  Lead category, e.g. TRADEMARK_REGISTRATION
    @param string $service   Shown in the slip header, e.g. "Trademark registration"
    @param string $price     Professional fee, e.g. "₹699"
    @param string $cta       Submit button label
    @param string $note      Optional line under the button
--}}
@php
    $formId = 'lead-' . strtolower($category);
@endphp
<div class="slip">
    <div class="flex items-start justify-between gap-4 border-b border-dashed border-rule pb-5">
        <div>
            <p class="text-sm text-ink-soft">Application for</p>
            <h2 class="t-sub mt-0.5">{{ $service }}</h2>
        </div>
        @if(!empty($price))
            <div class="text-right">
                <p class="font-display text-[1.75rem] font-bold leading-none text-ink">{{ $price }}</p>
                <p class="mt-1 text-xs text-ink-soft">professional fee</p>
            </div>
        @endif
    </div>

    @if($errors->any())
        <div class="mt-5 rounded-lg border border-alert/30 bg-alert-wash p-4 text-sm text-alert" role="alert">
            <p class="font-semibold">Check these details and send the form again:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('lead.store') }}" method="POST" class="relative mt-5 space-y-4">
        @csrf
        <input type="hidden" name="category" value="{{ $category }}">
        {{-- Honeypot: off screen and skipped by keyboard, so only bots fill it in --}}
        <div class="absolute -left-[9999px]" aria-hidden="true">
            <label for="{{ $formId }}-website">Website</label>
            <input id="{{ $formId }}-website" type="text" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <label for="{{ $formId }}-name" class="field-label">Your full name</label>
            <input id="{{ $formId }}-name" type="text" name="name" value="{{ old('name') }}" class="field" autocomplete="name" placeholder="As on your PAN card" required>
        </div>

        <div>
            <label for="{{ $formId }}-phone" class="field-label">Mobile number</label>
            <div class="flex">
                <span class="inline-flex items-center rounded-l-lg border border-r-0 border-rule bg-paper px-3.5 text-ink-soft">+91</span>
                <input id="{{ $formId }}-phone" type="tel" name="phone" value="{{ old('phone') }}"
                    class="field rounded-l-none"
                    inputmode="numeric" autocomplete="tel-national"
                    placeholder="10-digit number"
                    required
                    pattern="[0-9]{10}"
                    maxlength="10"
                    title="Enter your 10-digit mobile number."
                    oninput="this.value = this.value.replace(/[^0-9]/g, ''); this.setCustomValidity('');"
                    oninvalid="this.setCustomValidity('Enter your 10-digit mobile number.')">
            </div>
        </div>

        <div>
            <label for="{{ $formId }}-state" class="field-label">State</label>
            <select id="{{ $formId }}-state" name="state" class="field" required>
                @include('partials.state-options')
            </select>
        </div>

        <button type="submit" class="btn btn-action btn-lg w-full">{{ $cta }}</button>
        <p class="text-center text-sm text-ink-soft">{{ $note ?? 'We call you back within working hours. No payment is taken on this form.' }}</p>
    </form>
</div>
