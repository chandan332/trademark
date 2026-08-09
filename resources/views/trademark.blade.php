@extends('layouts.app')

@section('title', 'Trademark Registration')
@section('description', 'Apply for trademark registration online in India for your brand name, logo, or slogan. Fast filing support, search, objections, and renewal services.')

@section('content')
<!-- Page Banner -->
<section class="bg-[#0B1C3F] py-4 md:py-16 px-8 text-center">
    <h1 class="text-4xl md:text-5xl font-bold text-white tracking-wide">Trademark Registration in India</h1>
    <p class="text-gray-300 mt-4 text-sm max-w-2xl mx-auto md:text-xl">Protect your brand name, logo, slogan, and business identity with expert trademark filing support in India.</p>
</section>

<section class="py-8 md:py-16 px-8 bg-white">
    <div class="max-w-6xl mx-auto grid gap-8 lg:grid-cols-[1.2fr_0.8fr] items-start">
        <div>
            <h2 class="text-3xl font-bold text-[#0B1C3F] mb-4">Trademark Registration Made Simple</h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                Registering a trademark helps protect your business name, logo, and brand identity from misuse. Our team assists you with trademark search, filing, objection support, and renewal guidance so you can secure your brand confidently.
            </p>
            <p class="text-gray-600 leading-relaxed">
                Whether you are a startup, freelancer, or established company, trademark registration online in India can strengthen your market presence and improve brand trust.
            </p>
        </div>
        <div class="bg-orange-50 border border-orange-100 rounded-2xl p-6 shadow-sm">
            <h3 class="text-xl font-bold text-[#0B1C3F] mb-3">Why Choose Trademark Apply?</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li>• Fast and easy trademark registration support</li>
                <li>• Expert assistance for trademark search and filing</li>
                <li>• Guidance for objections and renewal services</li>
                <li>• Dedicated support for businesses across India</li>
            </ul>
        </div>
    </div>
</section>

<!-- Application & Info Section -->
<section class="py-8 md:py-20 px-8 bg-gray-50" id="trademark-form">
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-12">

        <!-- Left Column: Application Form -->
        <div class="lg:w-1/2 bg-white p-8 md:p-10 rounded-2xl shadow-xl border border-gray-100">
            <h2 class="text-3xl font-bold text-[#0B1C3F] mb-4">Apply Now</h2>
            <p class="text-gray-500 text-sm mb-8 leading-relaxed">
                Register your trademark with professional assistance for just ₹699. Fill in your details below, and our team will contact you to guide you through the next steps.
            </p>

            <!-- Error Messages Display (Optional but recommended) -->
            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-md">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="/lead" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" placeholder="Enter your full name" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Mobile Number <span class="text-red-500">*</span></label>
                    <input type="tel" name="phone" 
                        class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" 
                        placeholder="XXXXX XXXXX" 
                        required 
                        pattern="[0-9]{10}" 
                        maxlength="10" 
                        title="Please enter exactly 10 digits."
                        oninput="this.value = this.value.replace(/[^0-9]/g, ''); this.setCustomValidity('');" 
                        oninvalid="this.setCustomValidity('Please enter exactly 10 digits.')">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">State <span class="text-red-500">*</span></label>
                    <select name="state" class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition" required>
                        <option value="" disabled selected>Select your state</option>
                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                        <option value="Assam">Assam</option>
                        <option value="Bihar">Bihar</option>
                        <option value="Chhattisgarh">Chhattisgarh</option>
                        <option value="Goa">Goa</option>
                        <option value="Gujarat">Gujarat</option>
                        <option value="Haryana">Haryana</option>
                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                        <option value="Jharkhand">Jharkhand</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Manipur">Manipur</option>
                        <option value="Meghalaya">Meghalaya</option>
                        <option value="Mizoram">Mizoram</option>
                        <option value="Nagaland">Nagaland</option>
                        <option value="Odisha">Odisha</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Rajasthan">Rajasthan</option>
                        <option value="Sikkim">Sikkim</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Telangana">Telangana</option>
                        <option value="Tripura">Tripura</option>
                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                        <option value="Uttarakhand">Uttarakhand</option>
                        <option value="West Bengal">West Bengal</option>
                        <!-- Union Territories -->
                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                        <option value="Chandigarh">Chandigarh</option>
                        <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                        <option value="Ladakh">Ladakh</option>
                        <option value="Lakshadweep">Lakshadweep</option>
                        <option value="Puducherry">Puducherry</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold text-lg py-4 rounded-md shadow-lg transition duration-300 transform hover:-translate-y-1">
                    Get Started
                </button>
            </form>
        </div>

        <!-- Right Column: Info & Features -->
        <div class="lg:w-1/2 flex flex-col justify-center space-y-10">

            <!-- Pricing Banner -->
            <div class="bg-[#0B1C3F] p-8 rounded-xl shadow-lg border border-gray-800 flex items-center justify-between relative overflow-hidden">
                <div class="absolute -right-10 -top-10 w-32 h-32 bg-orange-500 rounded-full opacity-20"></div>
                <div class="relative z-10">
                    <h3 class="text-xl font-semibold text-orange-400 uppercase tracking-widest mb-1">Professional Service Fee</h3>
                    <p class="text-gray-300 text-sm">Includes Professional Assistance</p>
                </div>
                <div class="relative z-10 text-5xl font-bold text-white">
                    ₹699
                </div>
            </div>

            <!-- Why Apply Features -->
            <div>
                <h3 class="text-2xl font-bold text-[#0B1C3F] mb-6">Why Apply with Trademarkapply?</h3>
                <ul class="space-y-4">
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span>
                        <span class="font-medium">Simple & Easy Application Process</span>
                    </li>
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span>
                        <span class="font-medium">Professional Trademark Registration Assistance</span>
                    </li>
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span>
                        <span class="font-medium">Transparent Pricing</span>
                    </li>
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span>
                        <span class="font-medium">Dedicated Customer Support</span>
                    </li>
                    <li class="flex items-start text-gray-700">
                        <span class="text-green-500 mr-3 text-xl leading-none">✔️</span>
                        <span class="font-medium">Secure Online Application</span>
                    </li>
                </ul>
            </div>

            <!-- Important Note -->
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 rounded-r-lg shadow-sm">
                <h4 class="font-bold text-yellow-800 mb-2 flex items-center">
                    <span class="mr-2">⚠️</span> Important Note
                </h4>
                <p class="text-sm text-yellow-700 leading-relaxed">
                    The application fee covers professional assistance for trademark application filing. Trademark registration is subject to examination and applicable laws by the relevant government authority.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 px-8 bg-gray-50">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-3xl font-bold text-[#0B1C3F] mb-8 text-center">Frequently Asked Questions About Trademark Registration</h2>
        <div class="space-y-4">
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-semibold text-[#0B1C3F] mb-2">How long does trademark registration take in India?</h3>
                <p class="text-gray-600 text-sm">The process can take several months depending on examination, objections, and the nature of the mark.</p>
            </div>
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-semibold text-[#0B1C3F] mb-2">Can I register a logo or brand name?</h3>
                <p class="text-gray-600 text-sm">Yes, both logos and brand names can be protected through trademark registration when they are distinctive and eligible.</p>
            </div>
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-semibold text-[#0B1C3F] mb-2">Do I need a trademark search before filing?</h3>
                <p class="text-gray-600 text-sm">A trademark search is highly recommended to reduce the risk of conflict and improve your chances of successful registration.</p>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Help Section -->
<section class="py-16 px-8 bg-white text-center">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-[#0B1C3F] mb-4">Need Help With Your Trademark Application?</h2>
        <p class="text-gray-600 mb-8 text-lg">Start your trademark registration journey with expert support. Our team can guide you from search to filing and renewal.</p>

        <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
            <a href="/contact" class="flex items-center bg-[#0B1C3F] text-white px-8 py-4 rounded-full font-bold transition shadow-sm hover:bg-blue-900">
                <span class="text-2xl mr-3">📩</span> Request a Free Consultation
            </a>
            <a href="tel:+917605890360" class="flex items-center bg-gray-50 border border-gray-200 hover:border-orange-500 text-gray-800 hover:text-orange-500 px-8 py-4 rounded-full font-bold transition shadow-sm">
                <span class="text-2xl mr-3">📞</span> +91 76058 90360
            </a>
        </div>
    </div>
</section>
@endsection

@section('bodyscript')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    {
      "@@type": "Question",
      "name": "How long does trademark registration take in India?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "The process can take several months depending on examination, objections, and the nature of the mark."
      }
    },
    {
      "@@type": "Question",
      "name": "Can I register a logo or brand name?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes, both logos and brand names can be protected through trademark registration when they are distinctive and eligible."
      }
    },
    {
      "@@type": "Question",
      "name": "Do I need a trademark search before filing?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "A trademark search is highly recommended to reduce the risk of conflict and improve your chances of successful registration."
      }
    }
  ]
}
</script>
@endsection