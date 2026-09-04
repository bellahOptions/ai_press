<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Account') — Alet Inspirationz</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans antialiased">
<div class="min-h-screen flex">

    {{-- ── Left Brand Panel (lg+) ─────────────────────────────────── --}}
    <div class="hidden lg:flex lg:w-5/12 xl:w-[45%] relative flex-col justify-between overflow-hidden"
         style="background: linear-gradient(145deg,#7f1d1d 0%,#991b1b 40%,#b91c1c 100%);">

        {{-- Decorative circles --}}
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full opacity-10" style="background:rgba(255,255,255,.15)"></div>
        <div class="absolute top-1/3 -right-16 w-64 h-64 rounded-full opacity-10" style="background:rgba(255,255,255,.15)"></div>
        <div class="absolute -bottom-20 left-10 w-80 h-80 rounded-full opacity-10" style="background:rgba(255,255,255,.15)"></div>

        {{-- Dot grid overlay --}}
        <div class="absolute inset-0 opacity-[0.06]"
             style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:28px 28px"></div>

        {{-- Logo --}}
        <div class="relative z-10 p-10 xl:p-12">
            <a href="{{ route('landingPage') }}" class="inline-block">
                <img src="{{ asset('logo-wt.svg') }}" alt="Alet Inspirationz" class="h-10 w-auto" />
            </a>
        </div>

        {{-- Main content --}}
        <div class="relative z-10 px-10 xl:px-12 pb-4 space-y-10">
            <div>
                <p class="text-red-300 text-sm font-semibold tracking-widest uppercase mb-4">Your Print Partner</p>
                <h1 class="text-4xl xl:text-5xl font-bold text-white leading-tight">
                    Print.<br>Create.<br><span class="text-red-300">Inspire.</span>
                </h1>
                <p class="mt-5 text-red-200 text-base leading-relaxed max-w-sm">
                    Premium custom designs crafted to make your brand stand out. Manage every job, quote, and delivery — all in one place.
                </p>
            </div>

            {{-- Trust signals --}}
            <div class="space-y-3">
                @foreach([
                    ['icon'=>'M5 13l4 4L19 7', 'text'=>'Real-time job tracking & status updates'],
                    ['icon'=>'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M12 7h.01M15 7h.01M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z', 'text'=>'Instant quotes & easy project submission'],
                    ['icon'=>'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z', 'text'=>'Dedicated support from our Lagos team'],
                ] as $item)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="text-red-100 text-sm">{{ $item['text'] }}</span>
                </div>
                @endforeach
            </div>

            {{-- Divider quote --}}
            <blockquote class="border-l-2 border-red-400 pl-4">
                <p class="text-red-200 text-sm italic">"Quality you can see, service you can feel."</p>
                <cite class="text-red-400 text-xs mt-1 block">— Alet Inspirationz Prints Limited</cite>
            </blockquote>
        </div>

        {{-- Footer --}}
        <div class="relative z-10 px-10 xl:px-12 pb-8">
            <p class="text-red-400 text-xs">&copy; {{ date('Y') }} Alet Inspirationz Prints Limited. All rights reserved.</p>
        </div>
    </div>

    {{-- ── Right Form Panel ────────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col min-h-screen bg-gray-50">

        {{-- Mobile top bar --}}
        <div class="lg:hidden bg-gradient-to-r from-red-900 to-red-700 px-6 py-5 flex items-center justify-between">
            <a href="{{ route('landingPage') }}">
                <img src="{{ asset('logo-wt.svg') }}" alt="Alet Inspirationz" class="h-9 w-auto" />
            </a>
            <a href="{{ route('landingPage') }}"
               class="text-red-200 hover:text-white text-sm flex items-center gap-1 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to site
            </a>
        </div>

        {{-- Form area --}}
        <div class="flex-1 flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </div>

        {{-- Bottom note --}}
        <div class="lg:hidden text-center pb-6">
            <p class="text-xs text-gray-400">&copy; {{ date('Y') }} Alet Inspirationz Prints Limited</p>
        </div>
    </div>

</div>
</body>
</html>
