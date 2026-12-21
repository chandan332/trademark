<footer class="bg-ink text-white/80">
    <div class="wrap grid gap-12 py-16 md:grid-cols-[1.3fr_1fr_1fr]">
        <div>
            <p class="font-display text-xl font-bold text-white">Trademarkapply</p>
            <p class="mt-3 max-w-xs text-[0.9375rem] leading-relaxed">
                Help with trademark and copyright registration for businesses across India, from our office in Kolkata.
            </p>
            <a href="/trademark#trademark-form" class="btn btn-action mt-6">Start a trademark application</a>
        </div>

        <div>
            <p class="font-semibold text-white">Services and company</p>
            <ul class="mt-4 space-y-2.5 text-[0.9375rem]">
                <li><a href="/trademark" class="hover:text-white">Trademark registration</a></li>
                <li><a href="/copyright" class="hover:text-white">Copyright registration</a></li>
                <li><a href="/about" class="hover:text-white">About us</a></li>
                <li><a href="/contact" class="hover:text-white">Contact</a></li>
            </ul>
        </div>

        <div>
            <p class="font-semibold text-white">Reach us</p>
            <ul class="mt-4 space-y-3 text-[0.9375rem]">
                <li class="flex gap-3">
                    <i class="fa-solid fa-location-dot mt-1 w-4 text-saffron" aria-hidden="true"></i>
                    <span>{{ config('site.address.street') }}, {{ config('site.address.city') }} {{ config('site.address.postcode') }}</span>
                </li>
                <li class="flex gap-3">
                    <i class="fa-solid fa-phone mt-1 w-4 text-saffron" aria-hidden="true"></i>
                    <a href="tel:{{ config('site.phone') }}" class="hover:text-white">{{ config('site.phone_display') }}</a>
                </li>
                <li class="flex gap-3">
                    <i class="fa-solid fa-envelope mt-1 w-4 text-saffron" aria-hidden="true"></i>
                    <a href="mailto:{{ config('site.email') }}" class="hover:text-white">{{ config('site.email') }}</a>
                </li>
                <li class="flex gap-3">
                    <i class="fa-regular fa-clock mt-1 w-4 text-saffron" aria-hidden="true"></i>
                    <span>{{ config('site.hours') }}</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="wrap py-8 text-sm leading-relaxed text-white/60">
            <p class="max-w-4xl">
                <span class="font-semibold text-white/85">Disclaimer:</span> We are a private legal consultancy and are not affiliated with any government authority. This website is operated by trademarkapply.in, an independent consultancy. We do not represent any government agency, and the forms on this website are for assistance only, not legal representation.
            </p>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ date('Y') }} Trademarkapply. All rights reserved.</p>
                <ul class="flex flex-wrap gap-x-6 gap-y-2">
                    <li><a href="/privacy" class="hover:text-white">Privacy policy</a></li>
                    <li><a href="/terms" class="hover:text-white">Terms and conditions</a></li>
                    <li><a href="/refund" class="hover:text-white">Refund policy</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
