<div>
    @php
    $statusColors = [
        'draft'    => 'badge-neutral',
        'sent'     => 'badge-info',
        'accepted' => 'badge-success',
        'rejected' => 'badge-danger',
        'expired'  => 'badge-pending',
    ];
    @endphp

    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Quotations</h2>
            <p class="page-subtitle">Manage client quotations and convert to jobs</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card p-4 mb-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search"
                   type="text"
                   placeholder="Search ref # or client name…"
                   class="input pl-9"/>
        </div>
        <select wire:model.live="status" class="input sm:w-48">
            <option value="">All Statuses</option>
            <option value="draft">Draft</option>
            <option value="sent">Sent</option>
            <option value="accepted">Accepted</option>
            <option value="rejected">Rejected</option>
            <option value="expired">Expired</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Ref #</th>
                        <th>Client</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Valid Until</th>
                        <th class="text-right">Approval</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->quotations as $quotation)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $quotation->ref_number }}</td>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $quotation->client?->name ?? '—' }}</td>
                        <td class="px-4 py-3 font-semibold text-zinc-900">
                            ₦{{ number_format($quotation->total_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="badge {{ $statusColors[$quotation->status] ?? 'badge-neutral' }} capitalize">
                                {{ $quotation->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-zinc-600">
                            @if($quotation->valid_until)
                                <span class="{{ $quotation->valid_until->isPast() ? 'text-red-500' : '' }}">
                                    {{ $quotation->valid_until->format('d M Y') }}
                                </span>
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <livewire:workflow.approval-action :approvable="$quotation" :key="'qa-'.$quotation->id" />
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('ops.quotations.show', $quotation) }}" class="btn-link">
                                    View
                                </a>
                                @if($quotation->status === 'accepted' && !$quotation->jobOrder)
                                <button wire:click="convertToJob({{ $quotation->id }})"
                                        wire:confirm="Convert {{ $quotation->ref_number }} to a job order?"
                                        class="btn-link text-emerald-600 hover:text-emerald-800">
                                    → Job
                                </button>
                                @endif
                                @if(!$quotation->jobOrder)
                                <button wire:click="deleteQuotation({{ $quotation->id }})"
                                        wire:confirm="Delete {{ $quotation->ref_number }}? This cannot be undone."
                                        class="btn-link text-red-600 hover:text-red-800">
                                    Delete
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            No quotations found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->quotations->hasPages())
        <div class="px-4 py-3 border-t border-zinc-100">
            {{ $this->quotations->links() }}
        </div>
        @endif
    </div>
</div>
