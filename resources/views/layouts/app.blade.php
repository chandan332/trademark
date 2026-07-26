<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Landing Page')</title>
    <!-- Include Tailwind via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google tag (gtag.js) --> 
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17374834660"></script> <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'AW-17374834660'); 
    </script>
    <!-- Event snippet for Submit lead form 1 (1) conversion page -->
    <script> 
          gtag('event', 'conversion', {'send_to': 'AW-17374834660/rVEnCO2c2NMcEOTf-9xA'}); 
    </script>
    
    <!-- Google tag (gtag.js) --> 
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17374834660"></script>
    <script> 
        window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'AW-17374834660'); 
    </script>
    <!-- Event snippet for Submit lead form 1 (1) conversion page --> 
    <script> 
        gtag('event', 'conversion', {'send_to': 'AW-17374834660/rVEnCO2c2NMcEOTf-9xA'}); 
    </script>

    <!-- Google tag (gtag.js) --> 
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17374834660"></script> 
    <script> 
        window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'AW-17374834660'); 
    </script>
    <!-- Event snippet for Submit lead form (7) conversion page --> 
    <script> 
       gtag('event', 'conversion', { 'send_to': 'AW-17374834660/v9C7CJCd-NYcEOTf-9xA', 'value': 1.0, 'currency': 'INR' }); 
    </script>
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
        <a href="https://wa.me/917605890360" target="_blank" rel="noopener noreferrer" 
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
</body>
</html>
</body>
</html>