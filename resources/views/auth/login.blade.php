@extends('layouts.app')

@section('title', 'Admin Login - Trademarkapply')

@section('content')
<section class="py-16 md:py-28 px-4 bg-gray-50 min-h-[80vh] flex items-center justify-center">
    <div class="max-w-md w-full mx-auto">
        
        <div class="bg-white p-8 md:p-10 rounded-2xl shadow-xl border border-gray-100">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-[#0B1C3F]">Admin Portal</h1>
                <p class="text-gray-500 text-sm mt-2">Sign in to manage leads and analytics</p>
            </div>

            <!-- Session Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 text-sm rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-md">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@legalsuccessindia.com" 
                           class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••••" 
                           class="w-full px-4 py-3 rounded-md bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:bg-white transition">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500 mr-2">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="w-full bg-[#0B1C3F] hover:bg-orange-500 text-white font-bold py-3.5 rounded-md shadow-lg transition duration-300">
                    Sign In to Dashboard
                </button>
            </form>
        </div>

    </div>
</section>
@endsection