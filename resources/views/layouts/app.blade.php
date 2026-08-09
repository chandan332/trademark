<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Primary Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/jpeg" href="{{ Vite::asset('resources/images/logo.jpeg') }}">
    <title>@yield('title', 'Trademark Registration Online in India | Brand & Logo Registration | Trademark Apply')</title>
    <meta name="title" content="Trademark Registration Online in India | Brand & Logo Registration">
    <meta name="description" content="@yield('description', 'Register your brand name, logo, or business trademark online in India. Expert trademark filing, government registration, trademark search, objection handling, and renewal services at affordable prices.')">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="author" content="Trademark Apply">

    <!-- Canonical -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Trademark Registration Online in India')">
    <meta property="og:description" content="@yield('description', 'Protect your brand with professional trademark registration services across India.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Trademark Apply">
    <meta property="og:image" content="{{ Vite::asset('resources/images/logo.jpeg') }}">
    <meta property="og:image:alt" content="Trademark Apply Logo">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title','Trademark Registration Online in India')">
    <meta name="twitter:description" content="@yield('description','Apply for trademark registration online with experts. Brand name, logo, and business registration across India.')">
    <meta name="twitter:image" content="{{ Vite::asset('resources/images/logo.jpeg') }}">
    <meta name="twitter:image:alt" content="Trademark Apply Logo">
    <meta name="twitter:site" content="@TrademarkApply">

    <!-- Theme -->
    <meta name="theme-color" content="#0d6efd">

    <!-- Include Tailwind via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('headscript')
    
</head>

<body class="font-sans antialiased text-gray-900 bg-white">

    <!-- Include the common header -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Include the common footer -->
    @include('partials.footer')

    <!-- Floating Contact Buttons -->
    <div class="fixed bottom-6 right-6 flex flex-col gap-4 z-50">

        <!-- WhatsApp Icon -->
        <a href="https://wa.me/917605890360" target="_blank" rel="noopener noreferrer nofollow"
            class="w-14 h-14 bg-[#25D366] text-white rounded-full flex items-center justify-center shadow-xl hover:bg-[#20bd5a] hover:-translate-y-1 transition duration-300 group">
            <!-- Tooltip -->
            <span class="absolute right-16 bg-gray-800 text-white text-xs px-3 py-1.5 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Chat on WhatsApp
            </span>
            <i class="fa-brands fa-whatsapp text-3xl"></i>
        </a>

        <!-- Phone Icon -->
        <a href="tel:+917605890360"
            class="w-14 h-14 bg-[#0B1C3F] text-white rounded-full flex items-center justify-center shadow-xl hover:bg-orange-500 hover:-translate-y-1 transition duration-300 group">
            <!-- Tooltip -->
            <span class="absolute right-16 bg-gray-800 text-white text-xs px-3 py-1.5 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Call Us
            </span>
            <i class="fa-solid fa-phone text-xl"></i>
        </a>

    </div>
    
    @yield('bodyscript')
    
   <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "LegalService",
      "name": "Trademark Apply",
      "url": "https://trademarkapply.in",
      "logo": "{{ Vite::asset('resources/images/logo.jpeg') }}",
      "description": "Trademark registration services in India for brand names, logos and businesses.",
      "areaServed": "India",
      "serviceType": "Trademark Registration",
      "telephone": "+917605890360",
       "areaServed": {
            "@@type": "Country",
            "name": "India"
        },
        "serviceType": "Trademark Registration",
        "priceRange": "₹₹",
        "address": {
            "@@type": "PostalAddress",
            "addressCountry": "IN"
        }
    }
    </script>
</body>

</html>