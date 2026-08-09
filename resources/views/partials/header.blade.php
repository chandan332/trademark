<header class="w-full relative z-50">
    <!-- Top Dark Blue Bar -->
    <div class="hidden bg-[#0B1C3F] text-white text-[11px] sm:text-xs py-2 px-4 md:flex flex-col sm:flex-row justify-between items-center">
        <!-- Hidden on very small screens, visible on sm and up -->
        <div class="hidden sm:flex space-x-4 mb-2 sm:mb-0 text-center">
            <span>✓ 10,000+ Happy Clients</span>
            <span>✓ Expert Legal Professionals</span>
        </div>
        <!-- Mobile only simplified text -->
        <div class="flex sm:hidden mb-2 text-center font-semibold">
            <span>✓ Expert Legal Professionals</span>
        </div>
        
        <div class="flex space-x-4 items-center">
            <span>Follow Us: </span>
            <div class="flex space-x-2">
                <div class="w-4 h-4 bg-white rounded-full opacity-50 cursor-pointer hover:opacity-100"></div>
                <div class="w-4 h-4 bg-white rounded-full opacity-50 cursor-pointer hover:opacity-100"></div>
                <div class="w-4 h-4 bg-white rounded-full opacity-50 cursor-pointer hover:opacity-100"></div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white shadow-md px-4 sm:px-8 flex flex-wrap justify-between items-center">
        
        <!-- Logo Area -->
        <a href="/" class="flex items-center">
             <!-- IMPORTANT: Put your exact logo image tag here -->
             <img src="{{ Vite::asset('resources/images/logo.jpeg') }}" alt="Trademarkapply" class="h-16 md:h-24 w-auto object-contain">
        </a>

        <!-- Hamburger Menu Button (Visible only on mobile) -->
        <button id="mobile-menu-btn" class="lg:hidden p-2 text-[#0B1C3F] focus:outline-none hover:bg-gray-100 rounded-md transition">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <!-- Navigation Links & CTA (Hidden on mobile by default) -->
        <div id="mobile-menu" class="hidden w-full lg:flex lg:items-center lg:w-auto mt-4 lg:mt-0 basis-full lg:basis-auto transition-all duration-300">
            
            <ul class="flex flex-col lg:flex-row lg:space-x-6 space-y-4 lg:space-y-0 text-sm font-bold text-[#0B1C3F] uppercase items-center mb-6 lg:mb-0">
                <li class="hover:text-orange-500 transition"><a href="/">Home</a></li>
                <li class="hover:text-orange-500 transition"><a href="/about">About</a></li>
                <li class="hover:text-orange-500 transition"><a href="/trademark#trademark-form">Trademark</a></li>
                <li class="hover:text-orange-500 transition"><a href="/copyright#copyright-form">Copyright</a></li>
                <li class="hover:text-orange-500 transition"><a href="/contact#contact-form">Contact</a></li>
            </ul>

            <!-- Call to Action -->
            <div class="hidden xl:flex flex-col lg:flex-row items-center lg:ml-8 space-y-4 lg:space-y-0">
                <div class="text-center lg:text-right mr-6">
                    <p class="text-xs text-gray-500 font-medium">Call Us Now</p>
                    <p class="font-bold text-[#0B1C3F] text-lg">+91 76058 90360</p>
                </div>
                <button class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 lg:py-2 rounded-md font-bold text-sm shadow-lg transition duration-300 w-full lg:w-auto">
                    FREE CONSULTATION
                </button>
            </div>

        </div>
    </nav>
</header>

<!-- Simple Script for Mobile Menu Toggle -->
<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        // Toggle the classes to show/hide the menu on mobile
        menu.classList.toggle('hidden');
        menu.classList.toggle('flex');
        menu.classList.toggle('flex-col');
    });
</script>