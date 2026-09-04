@extends('layouts.newAuth')
@section('title', 'Verify Your Email')

@section('content')
<div>
    {{-- Icon --}}
    <div class="w-16 h-16 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center mb-6">
        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
    </div>

    <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Check your inbox</h2>
    <p class="mt-2 text-gray-500 text-sm leading-relaxed">
        Thanks for signing up! We've sent a verification link to your email address. Click the link to activate your account.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-5 flex items-start gap-3 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-800">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            A new verification link has been sent to your email.
        </div>
    @endif

    {{-- Info box --}}
    <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-800 flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>Didn't receive it? Check your spam folder, or request a new link below.</span>
    </div>

    <div class="mt-8 space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-red-800 to-red-600
                           hover:from-red-900 hover:to-red-700 text-white font-semibold py-3 px-6 rounded-xl
                           shadow-md hover:shadow-lg transition-all duration-200 text-sm">
                Resend verification email
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-white border border-gray-300 hover:bg-gray-50
                           text-gray-700 font-medium py-3 px-6 rounded-xl transition-colors text-sm">
                Sign out
            </button>
        </form>
    </div>

    <p class="mt-6 text-center text-xs text-gray-400">
        Need help?
        <a href="mailto:support@aletinspirationz.com.ng" class="text-red-600 hover:text-red-700 font-medium">
            Contact support
        </a>
    </p>
</div>
@endsection
