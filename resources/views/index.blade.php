@extends('layouts.app')

@section('title', 'Trademark Registration Online in India | Register Brand Name, Logo & Business Name')
@section('description', 'Register your brand name, logo, slogan, or business trademark online in India with expert trademark search, filing, objection handling, and renewal support.')

@section('content')
<!-- Hero Section (Rice Bowl) -->
 
<section class="relative bg-linear-to-b from-[#E6F0FA] to-white overflow-hidden py-8 md:py-20 px-8">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center relative z-10">
        
        <!-- Text Content -->
        <div class="md:w-1/2 mt-10 md:mt-0 text-center md:text-left z-20">
            <h1 class="text-5xl md:text-7xl font-serif font-bold text-[#4B61A6] leading-none">
                Protect Your Brand with 
                <span class="block text-2xl md:text-3xl text-gray-600 font-sans mt-2 tracking-widest">Trademark Registration</span>
            </h1>
            <p class="mt-6 text-gray-500 text-sm max-w-md mx-auto md:mx-0 leading-relaxed">
                Register your brand name, logo or slogan and secure your business identity across India.
            </p>
            <button class="mt-8 bg-[#4b62a6] hover:bg-[#4b62a689] text-white font-bold py-3 px-8 rounded-full shadow-lg transition duration-300">
                REGISTER NOW
            </button>
        </div>

        <!-- Image Content Area -->
        <div class="md:w-1/2 relative mt-16 md:mt-0 flex justify-center">
            <!-- Decorative Circle -->
            <div class="absolute bg-[#5C6BC0] rounded-full w-75 h-75 md:w-112.5 md:h-112.5 -z-10 top-1/2 transform -translate-y-1/2"></div>
            <!-- Main Bowl Image (Placeholder) -->
            <div class="w-64 h-64 md:w-96 md:h-96 bg-gray-300 rounded-full border-8 border-white shadow-2xl flex items-center justify-center text-gray-500">
                <img src="{{ Vite::asset('resources/images/logo.jpeg') }}" alt="Rice Bowl" class="w-full h-full object-cover shadow-lg rounded-full">
            </div>

            <!-- Floating Elements (Chopsticks, leaves, etc) -->
            <div class="absolute top-0 right-10 w-2 h-64 hidden md:block bg-gray-800 rotate-12 rounded"></div>
            <div class="absolute top-4 right-16 w-2 h-64 hidden md:block bg-gray-800 rotate-12 rounded"></div>
        </div>
    </div>
</section>

<!-- Why Trademark Registration Matters Section -->
<section class="py-20 px-8 bg-gray-50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-[#0B1C3F]">Why Trademark Registration Matters?</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100 flex items-start space-x-4">
                <div class="text-orange-500 text-2xl">🛡️</div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-2">Protect Brand Identity</h4>
                    <p class="text-sm text-gray-500">Secure your unique brand identity from competitors and copycats.</p>
                </div>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100 flex items-start space-x-4">
                <div class="text-orange-500 text-2xl">🚫</div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-2">Prevent Unauthorized Use</h4>
                    <p class="text-sm text-gray-500">Stop others from using your brand name or logo without permission.</p>
                </div>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100 flex items-start space-x-4">
                <div class="text-orange-500 text-2xl">🤝</div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-2">Build Customer Trust</h4>
                    <p class="text-sm text-gray-500">Establish authenticity and build long-term trust with your customers.</p>
                </div>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100 flex items-start space-x-4">
                <div class="text-orange-500 text-2xl">💎</div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-2">Valuable Business Asset</h4>
                    <p class="text-sm text-gray-500">Create an intangible asset that can be franchised or sold commercially.</p>
                </div>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100 flex items-start space-x-4">
                <div class="text-orange-500 text-2xl">⚖️</div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-2">Exclusive Legal Rights</h4>
                    <p class="text-sm text-gray-500">Gain nationwide exclusive rights to use your brand in your industry.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Registration Process Section -->
<section class="py-20 px-8 bg-white">
    <div class="max-w-7xl mx-auto text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-[#0B1C3F] mb-16 uppercase tracking-wider">Registration Process</h2>
        <div class="flex flex-col md:flex-row justify-center items-center md:items-start gap-8 relative">
            <!-- Connecting Line (Desktop) -->
            <div class="hidden md:block absolute top-10 left-1/8 right-1/8 h-0.5 bg-gray-200 -z-10 w-3/4 mx-auto"></div>

            <div class="flex flex-col items-center group w-full md:w-1/4">
                <div class="w-20 h-20 bg-white border-4 border-[#0B1C3F] text-[#0B1C3F] rounded-full flex items-center justify-center text-2xl font-bold mb-6 group-hover:bg-[#0B1C3F] group-hover:text-white transition duration-300">1</div>
                <h3 class="font-bold text-gray-800 mb-2">Step 1</h3>
                <p class="text-sm text-gray-500">Trademark Search</p>
            </div>
            <div class="flex flex-col items-center group w-full md:w-1/4">
                <div class="w-20 h-20 bg-white border-4 border-[#0B1C3F] text-[#0B1C3F] rounded-full flex items-center justify-center text-2xl font-bold mb-6 group-hover:bg-[#0B1C3F] group-hover:text-white transition duration-300">2</div>
                <h3 class="font-bold text-gray-800 mb-2">Step 2</h3>
                <p class="text-sm text-gray-500">Document Collection</p>
            </div>
            <div class="flex flex-col items-center group w-full md:w-1/4">
                <div class="w-20 h-20 bg-white border-4 border-[#0B1C3F] text-[#0B1C3F] rounded-full flex items-center justify-center text-2xl font-bold mb-6 group-hover:bg-[#0B1C3F] group-hover:text-white transition duration-300">3</div>
                <h3 class="font-bold text-gray-800 mb-2">Step 3</h3>
                <p class="text-sm text-gray-500">Application Filing</p>
            </div>
            <div class="flex flex-col items-center group w-full md:w-1/4">
                <div class="w-20 h-20 bg-white border-4 border-[#0B1C3F] text-[#0B1C3F] rounded-full flex items-center justify-center text-2xl font-bold mb-6 group-hover:bg-[#0B1C3F] group-hover:text-white transition duration-300">4</div>
                <h3 class="font-bold text-gray-800 mb-2">Step 4</h3>
                <p class="text-sm text-gray-500">TM Application Number</p>
            </div>
        </div>
    </div>
</section>

<!-- Documents Required & Why Choose Us Split Section -->
<section class="py-20 px-8 bg-gray-50">
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-16">
        
        <!-- Documents Required -->
        <div class="lg:w-1/2">
            <h2 class="text-3xl font-bold text-[#0B1C3F] mb-8">Documents Required</h2>
            <ul class="space-y-4">
                <li class="flex items-center bg-white p-4 rounded shadow-sm border-l-4 border-orange-500">
                    <span class="text-green-500 mr-3">✓</span> <span class="font-semibold text-gray-700">Aadhaar Card</span>
                </li>
                <li class="flex items-center bg-white p-4 rounded shadow-sm border-l-4 border-orange-500">
                    <span class="text-green-500 mr-3">✓</span> <span class="font-semibold text-gray-700">PAN Card</span>
                </li>
                <li class="flex items-center bg-white p-4 rounded shadow-sm border-l-4 border-orange-500">
                    <span class="text-green-500 mr-3">✓</span> <span class="font-semibold text-gray-700">Brand Name</span>
                </li>
                <li class="flex items-center bg-white p-4 rounded shadow-sm border-l-4 border-orange-500">
                    <span class="text-green-500 mr-3">✓</span> <span class="font-semibold text-gray-700">Logo (Optional)</span>
                </li>
                <li class="flex items-center bg-white p-4 rounded shadow-sm border-l-4 border-orange-500">
                    <span class="text-green-500 mr-3">✓</span> <span class="font-semibold text-gray-700">Mobile Number & Email ID</span>
                </li>
            </ul>
        </div>

        <!-- Why Choose Us -->
        <div class="lg:w-1/2 bg-[#0B1C3F] text-white p-10 rounded-2xl shadow-xl">
            <h2 class="text-3xl font-bold mb-8">Why Choose Us?</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center font-bold">★</div>
                    <span class="font-semibold">Expert Assistance</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center font-bold">₹</div>
                    <span class="font-semibold">Affordable Pricing</span>
                </div>
                
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center font-bold">💻</div>
                    <span class="font-semibold">100% Online Process</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center font-bold">⚡</div>
                    <span class="font-semibold">Quick Support</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center font-bold">🔍</div>
                    <span class="font-semibold">Transparent Process</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final Call to Action -->
<section class="py-16 px-8 bg-linear-to-r from-orange-500 to-yellow-500 text-center">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl md:text-5xl font-bold text-white py-4 shadow-sm">Ready to Protect Your Brand?</h2>
        <p class="text-lg text-white mb-8 font-medium">Start your trademark registration today and secure your business future.</p>
        <button class="bg-[#0B1C3F] hover:bg-blue-900 text-white font-bold text-lg py-4 px-10 rounded-full shadow-2xl transition duration-300 transform hover:-translate-y-1">
            APPLY NOW ➔
        </button>
    </div>
</section>

<!-- Happy Customers Section -->
<section class="py-24 px-8 bg-white relative overflow-hidden">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-16 relative z-10">
        <!-- Quote Area -->
        <div class="md:w-1/2 relative flex justify-center">
            <!-- Decorative Blob/Bubble -->
            <div class="bg-white rounded-3xl rounded-tl-none shadow-xl p-8 max-w-sm relative z-10 border border-gray-100">
                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    These people are real and trustworthy. When I contacted them, I was wondering what kind of people they are, but their response is very good and the process is completed very quickly and you get your certificate. Thank you very much for this legal service.😊♥️🙏
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full shrink-0"><i class="fa-solid fa-circle-user text-5xl text-gray-300"></i></div>
                    <div>
                        <h4 class="font-bold text-gray-800 text-sm">Ruby Dubey</h4>
                        <p class="text-teal-400 text-xs">@ruby_dubey</p>
                    </div>
                </div>
            </div>
            <!-- Half image clipping on the left (decorative) -->
            <div class="absolute -left-32 -top-16 w-64 h-64 bg-gray-200 rounded-full -z-10 opacity-50">
                <!-- <img src="{{ Vite::asset('resources/images/logo.jpeg') }}" alt="Rice Bowl" class="w-full h-full object-cover rounded-full"> -->
            </div>
        </div>

        <!-- Text Area -->
        <div class="md:w-1/2 text-center md:text-left">
            <h2 class="text-3xl md:text-4xl font-light text-gray-800 mb-6">
                Our Happy<br><span class="font-semibold">Customers</span>
            </h2>
            <p class="text-gray-500 text-sm leading-relaxed mb-8 max-w-sm mx-auto md:mx-0">
                Our biggest achievement is your satisfaction...
            </p>
            <div class="flex justify-center md:justify-start gap-4 text-teal-400">
                <button class="opacity-50 hover:opacity-100">←</button>
                <button class="hover:opacity-80">→</button>
            </div>
        </div>
    </div>
</section>

@endsection