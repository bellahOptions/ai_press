@extends('layouts.newAuth')
@section('title', 'Create Account')

@section('content')
<div>
    {{-- Header --}}
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Create your account</h2>
        <p class="mt-2 text-gray-500 text-sm">Join thousands of clients who trust us with their print projects</p>
    </div>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="mb-6 flex items-start gap-3 p-4 bg-red-50 border border-red-200 rounded-xl text-sm">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <ul class="text-red-700 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        {{-- Name row --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="firstName" class="block text-sm font-medium text-gray-700 mb-1.5">First name <span class="text-red-500">*</span></label>
                <input id="firstName" type="text" name="firstName" value="{{ old('firstName') }}" required autofocus
                       class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400
                              focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition text-sm"
                       placeholder="John" />
            </div>
            <div>
                <label for="lastName" class="block text-sm font-medium text-gray-700 mb-1.5">Last name <span class="text-red-500">*</span></label>
                <input id="lastName" type="text" name="lastName" value="{{ old('lastName') }}" required
                       class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400
                              focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition text-sm"
                       placeholder="Doe" />
            </div>
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email address <span class="text-red-500">*</span></label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400
                          focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition text-sm"
                   placeholder="you@example.com" />
        </div>

        {{-- Password row --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input id="regPassword" type="password" name="password" required
                           class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400
                                  focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition text-sm pr-10"
                           placeholder="Min. 8 chars" />
                    <button type="button" onclick="togglePwd('regPassword', this)"
                            class="absolute inset-y-0 right-0 px-3 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Confirm <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input id="regPasswordConfirm" type="password" name="password_confirmation" required
                           class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400
                                  focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition text-sm pr-10"
                           placeholder="Repeat" />
                    <button type="button" onclick="togglePwd('regPasswordConfirm', this)"
                            class="absolute inset-y-0 right-0 px-3 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Contact row --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">Phone <span class="text-gray-400 font-normal">(optional)</span></label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                       class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400
                              focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition text-sm"
                       placeholder="+234 800 000 0000" />
            </div>
            <div>
                <label for="companyName" class="block text-sm font-medium text-gray-700 mb-1.5">Company <span class="text-gray-400 font-normal">(optional)</span></label>
                <input id="companyName" type="text" name="companyName" value="{{ old('companyName') }}"
                       class="w-full px-4 py-3 bg-white border border-gray-300 rounded-xl text-gray-900 placeholder-gray-400
                              focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition text-sm"
                       placeholder="Your company" />
            </div>
        </div>

        {{-- Terms --}}
        <div class="flex items-start gap-3">
            <input id="terms" name="terms" type="checkbox" required
                   class="h-4 w-4 mt-0.5 text-red-600 border-gray-300 rounded focus:ring-red-500 flex-shrink-0">
            <label for="terms" class="text-sm text-gray-600">
                I agree to the
                <a href="#" class="text-red-600 hover:text-red-700 font-medium">Terms of Service</a>
                and
                <a href="#" class="text-red-600 hover:text-red-700 font-medium">Privacy Policy</a>
            </label>
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-red-800 to-red-600
                       hover:from-red-900 hover:to-red-700 text-white font-semibold py-3 px-6 rounded-xl
                       shadow-md hover:shadow-lg transition-all duration-200 text-sm">
            Create my account
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-red-600 hover:text-red-700 transition-colors">
            Sign in →
        </a>
    </p>
</div>

<script>
function togglePwd(id, btn) {
    const input = document.getElementById(id);
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    btn.querySelector('.eye-open').classList.toggle('hidden', show);
    btn.querySelector('.eye-closed').classList.toggle('hidden', !show);
}
</script>
@endsection
