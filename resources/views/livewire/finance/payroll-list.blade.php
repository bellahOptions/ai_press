<div>
    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif

    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Payroll</h2>
            <p class="page-subtitle">Staff payroll records and payment tracking</p>
        </div>
        <a href="{{ route('ops.payroll.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Payroll
        </a>
    </div>

    {{-- Filters --}}
    <div class="card p-4 mb-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search"
                   type="text" placeholder="Search staff name…"
                   class="input pl-9"/>
        </div>
        <select wire:model.live="year" class="input sm:w-36">
            <option value="">All Years</option>
            @for($y = now()->year; $y >= now()->year - 5; $y--)
            <option value="{{ $y }}">{{ $y }}</option>
            @endfor
        </select>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Staff Name</th>
                        <th>Period</th>
                        <th class="text-right">Gross</th>
                        <th class="text-right">Deductions</th>
                        <th class="text-right">Net</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->payrolls as $payroll)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-zinc-100 flex items-center justify-center text-zinc-600 font-semibold text-xs flex-shrink-0">
                                    {{ strtoupper(substr($payroll->user?->name ?? '?', 0, 1)) }}
                                </div>
                                <span class="font-medium text-zinc-900">{{ $payroll->user?->name ?? '—' }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-zinc-600">
                            {{ $payroll->period_start?->format('d M Y') }} – {{ $payroll->period_end?->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-right text-zinc-700">
                            ₦{{ number_format($payroll->gross_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3 text-right text-red-600">
                            - ₦{{ number_format($payroll->deductions_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-zinc-900">
                            ₦{{ number_format($payroll->net_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3">
                            @if($payroll->paid)
                            <span class="badge badge-success">Paid</span>
                            @else
                            <span class="badge badge-pending">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                @if(!$payroll->paid)
                                <button wire:click="markPaid({{ $payroll->id }})"
                                        wire:confirm="Mark this payroll as paid?"
                                        class="btn-link text-emerald-600 hover:text-emerald-700">
                                    Record Payment
                                </button>
                                @else
                                <span class="text-xs text-zinc-400">
                                    Paid {{ $payroll->paid_at?->format('d M Y') }}
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            No payroll records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->payrolls->hasPages())
        <div class="px-4 py-3 border-t border-zinc-200">
            {{ $this->payrolls->links() }}
        </div>
        @endif
    </div>
</div>
