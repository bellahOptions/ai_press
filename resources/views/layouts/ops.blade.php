<!DOCTYPE html>
<html lang="en" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ops Dashboard') — Alet Ops</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/apexcharts" defer></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full" x-data="{ sidebarOpen: false }">

<div class="flex h-full min-h-screen">

    {{-- Sidebar --}}
    <aside class="hidden lg:flex lg:flex-col lg:w-60 lg:fixed lg:inset-y-0 border-r border-zinc-200 z-30">
        @include('layouts.ops-sidebar')
    </aside>

    {{-- Mobile sidebar overlay --}}
    <div class="lg:hidden" x-show="sidebarOpen" x-cloak>
        <div class="fixed inset-0 bg-black/40 z-40" @click="sidebarOpen = false"></div>
        <div class="fixed inset-y-0 left-0 w-64 border-r border-zinc-200 z-50 flex flex-col">
            @include('layouts.ops-sidebar')
        </div>
    </div>

    {{-- Main content --}}
    <div class="flex-1 lg:pl-60 flex flex-col min-h-screen">

        {{-- Top bar --}}
        <header class="sticky top-0 z-20 bg-white/80 backdrop-blur border-b border-zinc-200">
            <div class="flex items-center justify-between h-14 px-4 lg:px-6">
                <div class="flex items-center gap-3">
                    <button class="lg:hidden text-zinc-500 hover:text-zinc-900" @click="sidebarOpen = !sidebarOpen">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-sm font-semibold text-zinc-900">@yield('page-title', 'Operations')</h1>
                </div>
                <div class="flex items-center gap-3">
                    {{-- Low stock badge --}}
                    @php $lowStockCount = \App\Models\Material::whereColumn('current_stock', '<=', 'reorder_threshold')->where('active', true)->count(); @endphp
                    @if($lowStockCount > 0)
                    <a href="{{ route('ops.inventory.index') }}" class="flex items-center gap-1.5 badge badge-pending !text-xs !px-2.5 !py-1.5 hover:bg-amber-100 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        {{ $lowStockCount }} Low Stock
                    </a>
                    @endif

                    {{-- User dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 text-sm text-zinc-700 hover:text-zinc-900">
                            <div class="w-7 h-7 rounded-full bg-zinc-900 flex items-center justify-center text-white font-medium text-xs">
                                {{ substr(auth()->user()->firstName, 0, 1) }}{{ substr(auth()->user()->lastName, 0, 1) }}
                            </div>
                            <span class="hidden sm:block font-medium">{{ auth()->user()->firstName }}</span>
                            <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-cloak @click.outside="open = false"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-zinc-200 py-1 z-50">
                            <div class="px-3.5 py-2 border-b border-zinc-100">
                                <p class="text-xs font-semibold text-zinc-900">{{ auth()->user()->firstName . ' ' . auth()->user()->lastName }}</p>
                                <p class="text-xs text-zinc-500">{{ auth()->user()->getRoleNames()->first() }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3.5 py-2 text-sm text-zinc-700 hover:bg-zinc-50">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left flex items-center gap-2 px-3.5 py-2 text-sm text-red-600 hover:bg-red-50">Sign Out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Flash messages --}}
        @if(session('success'))
        <div class="mx-4 mt-4 lg:mx-6 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md px-4 py-3 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="mx-4 mt-4 lg:mx-6 bg-red-50 border border-red-200 text-red-800 rounded-md px-4 py-3 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
        @endif

        {{-- Page content --}}
        <main class="flex-1 p-4 lg:p-6 bg-zinc-50">
            @yield('content')
        </main>

        <footer class="text-center py-4 text-xs text-zinc-400 border-t border-zinc-200 bg-white">
            Alet Inspirationz Ops System &mdash; {{ now()->format('Y') }}
        </footer>
    </div>
</div>

@livewireScripts
@stack('scripts')
</body>
</html>
