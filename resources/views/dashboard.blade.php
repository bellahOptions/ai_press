@extends('layouts.auth.theme')
@section('title', 'My Dashboard')

@section('content')
<div class="bg-gray-50 min-h-screen">

    {{-- ── Welcome Hero ─────────────────────────────────────────── --}}
    <section class="relative overflow-hidden" style="background:linear-gradient(135deg,#7f1d1d 0%,#991b1b 45%,#b91c1c 100%)">
        {{-- Dot pattern --}}
        <div class="absolute inset-0 opacity-[0.07]"
             style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:24px 24px"></div>
        {{-- Decorative circle --}}
        <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-white/5"></div>
        <div class="absolute -left-10 bottom-0 w-48 h-48 rounded-full bg-white/5"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-12">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">

                {{-- Greeting --}}
                <div class="flex items-center gap-5">
                    {{-- Avatar --}}
                    <div class="w-16 h-16 rounded-2xl bg-white/20 border-2 border-white/30 flex items-center justify-center flex-shrink-0 text-2xl font-bold text-white shadow-lg">
                        {{ strtoupper(substr(Auth::user()->firstName, 0, 1)) }}{{ strtoupper(substr(Auth::user()->lastName, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-red-300 text-sm font-medium">Welcome back,</p>
                        <h1 class="text-2xl md:text-3xl font-bold text-white leading-tight">
                            {{ Auth::user()->firstName }} {{ Auth::user()->lastName }}
                        </h1>
                        <p class="text-red-200 text-sm mt-0.5">Here's what's happening with your print jobs</p>
                    </div>
                </div>

                {{-- Quick action --}}
                <a href="{{ route('quote') }}"
                   class="inline-flex items-center gap-2 bg-white text-red-700 font-semibold px-5 py-3 rounded-xl
                          shadow-md hover:shadow-lg hover:bg-red-50 transition-all duration-200 text-sm flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    New Print Job
                </a>
            </div>

            {{-- Stats strip --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-8">
                @foreach([
                    ['label'=>'Total Jobs',     'value'=>'6',  'icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',  'color'=>'bg-white/10'],
                    ['label'=>'In Progress',    'value'=>'3',  'icon'=>'M13 10V3L4 14h7v7l9-11h-7z', 'color'=>'bg-white/10'],
                    ['label'=>'Completed',      'value'=>'1',  'icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color'=>'bg-white/10'],
                    ['label'=>'Pending Review', 'value'=>'2',  'icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color'=>'bg-white/10'],
                ] as $stat)
                <div class="{{ $stat['color'] }} backdrop-blur-sm border border-white/15 rounded-xl px-4 py-3 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-white">{{ $stat['value'] }}</p>
                        <p class="text-red-300 text-xs">{{ $stat['label'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ── Quick Actions ────────────────────────────────────────── --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach([
                ['label'=>'Track a Job',       'icon'=>'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7', 'color'=>'text-blue-600 bg-blue-50 border-blue-200',  'href'=>'#'],
                ['label'=>'Get a Quote',        'icon'=>'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M12 7h.01M15 7h.01M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z', 'color'=>'text-red-600 bg-red-50 border-red-200',    'href'=>route('quote')],
                ['label'=>'Contact Support',    'icon'=>'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'color'=>'text-green-600 bg-green-50 border-green-200', 'href'=>route('contact')],
                ['label'=>'View Services',      'icon'=>'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', 'color'=>'text-purple-600 bg-purple-50 border-purple-200','href'=>route('services')],
            ] as $action)
            <a href="{{ $action['href'] }}"
               class="flex items-center gap-3 px-4 py-3.5 bg-white rounded-xl border {{ $action['color'] }}
                      hover:shadow-md transition-all duration-200 text-sm font-medium">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ str_replace(['text-', 'border-'], ['bg-', 'border-'], explode(' ', $action['color'])[0]) }}/10">
                    <svg class="w-4 h-4 {{ explode(' ', $action['color'])[0] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $action['icon'] }}"/>
                    </svg>
                </div>
                {{ $action['label'] }}
            </a>
            @endforeach
        </div>
    </section>

    {{-- ── Jobs Section ─────────────────────────────────────────── --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">

        {{-- Section header --}}
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-xl font-bold text-gray-900">My Print Jobs</h2>
                <p class="text-gray-500 text-sm mt-0.5">Track and manage your active projects</p>
            </div>
            {{-- Filter pills --}}
            <div class="hidden sm:flex items-center gap-2">
                <button class="px-3 py-1.5 bg-red-600 text-white text-xs font-semibold rounded-lg">All</button>
                <button class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-medium rounded-lg hover:bg-gray-50">Active</button>
                <button class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-medium rounded-lg hover:bg-gray-50">Completed</button>
            </div>
        </div>

        {{-- Job cards grid --}}
        @php
        $jobs = [
            ['name'=>'APC Calendar',       'qty'=>'10,000 copies', 'status'=>'Sourcing',    'badge'=>'bg-amber-100 text-amber-700 border-amber-200',  'bar'=>'bg-amber-400',  'eta'=>'94 hrs',  'progress'=>15],
            ['name'=>'Company Brochure',    'qty'=>'5,000 copies',  'status'=>'In Progress', 'badge'=>'bg-blue-100 text-blue-700 border-blue-200',     'bar'=>'bg-blue-500',   'eta'=>'48 hrs',  'progress'=>55],
            ['name'=>'Event Banners',       'qty'=>'50 pieces',     'status'=>'Completed',   'badge'=>'bg-green-100 text-green-700 border-green-200',   'bar'=>'bg-green-500',  'eta'=>'Done',    'progress'=>100],
            ['name'=>'Business Cards',      'qty'=>'1,000 copies',  'status'=>'Printing',    'badge'=>'bg-purple-100 text-purple-700 border-purple-200','bar'=>'bg-purple-500', 'eta'=>'12 hrs',  'progress'=>70],
            ['name'=>'Annual Report',       'qty'=>'500 copies',    'status'=>'Pending',     'badge'=>'bg-red-100 text-red-700 border-red-200',         'bar'=>'bg-red-400',    'eta'=>'72 hrs',  'progress'=>5],
            ['name'=>'Promotional Flyers',  'qty'=>'2,500 copies',  'status'=>'Designing',   'badge'=>'bg-indigo-100 text-indigo-700 border-indigo-200','bar'=>'bg-indigo-500', 'eta'=>'36 hrs',  'progress'=>30],
        ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($jobs as $job)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col">

                {{-- Progress bar strip --}}
                <div class="h-1 w-full bg-gray-100">
                    <div class="{{ $job['bar'] }} h-full rounded-full transition-all duration-500"
                         style="width:{{ $job['progress'] }}%"></div>
                </div>

                <div class="p-5 flex-1">
                    {{-- Top row --}}
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 17H17.01M6.2 6H17.8C18.9201 6 19.4802 6 19.908 6.21799C20.2843 6.40973 20.5903 6.71569 20.782 7.09202C21 7.51984 21 8.07989 21 9.2V17.8C21 18.9201 21 19.4802 20.782 19.908C20.5903 20.2843 20.2843 20.5903 19.908 20.782C19.4802 21 18.9201 21 17.8 21H6.2C5.07989 21 4.51984 21 4.09202 20.782C3.71569 20.5903 3.40973 20.2843 3.21799 19.908C3 19.4802 3 18.9201 3 17.8V9.2C3 8.07989 3 7.51984 3.21799 7.09202C3.40973 6.71569 3.71569 6.40973 4.09202 6.21799C4.51984 6 5.07989 6 6.2 6Z"/>
                            </svg>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold border {{ $job['badge'] }}">
                            {{ $job['status'] }}
                        </span>
                    </div>

                    {{-- Job name --}}
                    <h3 class="font-bold text-gray-900 text-lg mb-3 leading-tight">{{ $job['name'] }}</h3>

                    {{-- Meta --}}
                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                            {{ $job['qty'] }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $job['eta'] }}
                        </span>
                    </div>

                    {{-- Progress label --}}
                    <div class="mt-3 flex items-center justify-between text-xs text-gray-400">
                        <span>Progress</span>
                        <span class="font-medium text-gray-600">{{ $job['progress'] }}%</span>
                    </div>
                    <div class="mt-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="{{ $job['bar'] }} h-full rounded-full" style="width:{{ $job['progress'] }}%"></div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex gap-2">
                    <a href="#"
                       class="flex-1 flex items-center justify-center gap-1.5 py-2.5 bg-gray-900 hover:bg-gray-800
                              text-white text-xs font-semibold rounded-xl transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View Details
                    </a>
                    <a href="#"
                       class="flex-1 flex items-center justify-center gap-1.5 py-2.5 bg-red-600 hover:bg-red-700
                              text-white text-xs font-semibold rounded-xl transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        Review
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Empty state (hidden by default — show when $jobs is empty) --}}
        {{-- @if(empty($jobs))
        <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-gray-900 font-semibold">No jobs yet</h3>
            <p class="text-gray-500 text-sm mt-1">Start by submitting a new print job request.</p>
            <a href="{{ route('quote') }}" class="mt-4 inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition-colors">
                Get a Quote
            </a>
        </div>
        @endif --}}

    </section>
</div>
@endsection
