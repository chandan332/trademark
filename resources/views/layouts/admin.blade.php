<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#16205A">
    <link rel="icon" type="image/jpeg" href="{{ Vite::asset('resources/images/logo.jpeg') }}">
    <title>@yield('title', 'Admin - Trademarkapply')</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('headscript')
</head>

<body>
    <header class="border-b border-rule bg-white">
        <div class="wrap flex h-16 max-w-7xl items-center justify-between gap-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ Vite::asset('resources/images/logo.jpeg') }}" alt="" class="h-10 w-auto">
                <span class="font-display text-[0.9375rem] font-bold text-ink">Admin</span>
            </a>
            <div class="flex items-center gap-2 sm:gap-4">
                <a href="/" target="_blank" rel="noopener" class="hidden text-[0.9375rem] font-semibold text-ink-soft hover:text-ink sm:inline">View website</a>
                <span class="hidden text-[0.9375rem] text-ink-soft md:inline">{{ auth()->user()->name ?? '' }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-line px-4 py-2 text-[0.9375rem]">
                        <i class="fa-solid fa-right-from-bracket text-sm" aria-hidden="true"></i> Sign out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    @yield('bodyscript')
</body>

</html>
