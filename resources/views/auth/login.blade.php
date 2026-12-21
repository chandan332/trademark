@extends('layouts.app')

@section('title', 'Admin Login - Trademarkapply')
@section('robots', 'noindex, nofollow')

@section('content')
<section>
    <div class="wrap py-16 md:py-24">
        <div class="slip mx-auto max-w-md">
            <div class="border-b border-dashed border-rule pb-5">
                <p class="text-sm text-ink-soft">Staff only</p>
                <h1 class="t-sub mt-0.5">Sign in to the admin dashboard</h1>
            </div>

            @if(session('success') || $errors->any())
                <div class="mt-5 space-y-3 text-sm">@include('partials.alerts')</div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="login-email" class="field-label">Email address</label>
                    <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        placeholder="you@trademarkapply.in" class="field">
                </div>

                <div>
                    <label for="login-password" class="field-label">Password</label>
                    <input id="login-password" type="password" name="password" required autocomplete="current-password" class="field">
                </div>

                <label class="flex items-center gap-2.5 text-[0.9375rem] text-ink-soft">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-rule accent-ink">
                    Keep me signed in on this device
                </label>

                <button type="submit" class="btn btn-ink btn-lg w-full">Sign in</button>
            </form>
        </div>
    </div>
</section>
@endsection
