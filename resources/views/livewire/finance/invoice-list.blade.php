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
            <h2 class="page-title">Invoices</h2>
            <p class="page-subtitle">Manage client invoices and payments</p>
        </div>
        <a href="{{ route('ops.invoices.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Invoice
        </a>
    </div>

    {{-- Filters --}}
    <div class="card p-4 mb-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search"
                   type="text"
                   placeholder="Search invoice # or client name…"
                   class="input pl-9"/>
        </div>
        <select wire:model.live="status" class="input sm:w-48">
            <option value="">All Statuses</option>
            <option value="draft">Draft</option>
            <option value="sent">Sent</option>
            <option value="partial">Partial</option>
            <option value="paid">Paid</option>
            <option value="overdue">Overdue</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Client</th>
                        <th class="text-right">Total</th>
                        <th class="text-right">Advance Paid</th>
                        <th class="text-right">Balance</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->invoices as $inv)
                    @php
                        $isOverdue = $inv->due_date && $inv->due_date->isPast() && !in_array($inv->status, ['paid','cancelled']);
                        $statusClasses = [
                            'draft'     => 'badge-neutral',
                            'sent'      => 'badge-info',
                            'partial'   => 'badge-pending',
                            'paid'      => 'badge-success',
                            'overdue'   => 'badge-danger',
                            'cancelled' => 'badge-neutral',
                        ];
                    @endphp
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-zinc-700">{{ $inv->invoice_number }}</td>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $inv->client?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-medium text-zinc-900">
                            ₦{{ number_format($inv->total_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3 text-right text-zinc-600">
                            ₦{{ number_format($inv->advance_paid_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold {{ $inv->balance_kobo > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                            ₦{{ number_format($inv->balance_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="badge {{ $statusClasses[$inv->status] ?? 'badge-neutral' }} capitalize">
                                {{ $inv->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 {{ $isOverdue ? 'text-red-600 font-semibold' : 'text-zinc-600' }}">
                            {{ $inv->due_date ? $inv->due_date->format('d M Y') : '—' }}
                            @if($isOverdue) <span class="text-xs">(Overdue)</span> @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('ops.invoices.show', $inv) }}" class="btn-link">View</a>
                                @if(!in_array($inv->status, ['paid','cancelled']))
                                <a href="{{ route('ops.invoices.payment', $inv) }}" class="btn-link text-emerald-600 hover:text-emerald-700">
                                    Pay
                                </a>
                                @endif
                                <a href="{{ route('ops.invoices.pdf', $inv->id) }}" target="_blank" class="btn-link">
                                    PDF
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            No invoices found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->invoices->hasPages())
        <div class="px-4 py-3 border-t border-zinc-200">
            {{ $this->invoices->links() }}
        </div>
        @endif
    </div>
</div>
