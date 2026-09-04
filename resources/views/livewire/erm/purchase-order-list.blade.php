<div>
    @php
    $statusColors = [
        'draft'     => 'badge-neutral',
        'sent'      => 'badge-info',
        'received'  => 'badge-success',
        'partial'   => 'badge-pending',
        'cancelled' => 'badge-danger',
    ];
    $statusLabels = [
        'draft'     => 'Draft',
        'sent'      => 'Sent',
        'received'  => 'Received',
        'partial'   => 'Partial',
        'cancelled' => 'Cancelled',
    ];
    @endphp

    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Purchase Orders</h2>
            <p class="page-subtitle">Manage supplier purchase orders</p>
        </div>
        <a href="#" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New PO
        </a>
    </div>

    {{-- Status filter pills --}}
    <div class="card p-4 mb-4">
        <div class="flex flex-wrap gap-2">
            @foreach($statusLabels as $s => $label)
            <button wire:click="$set('status', '{{ $s }}')"
                    class="badge {{ $statusColors[$s] }} {{ $status === $s ? 'ring-2 ring-offset-1 ring-current' : 'opacity-80 hover:opacity-100' }} transition cursor-pointer">
                {{ $label }}
                <span class="font-bold ml-1">{{ $this->statusCounts[$s] ?? 0 }}</span>
            </button>
            @endforeach
            @if($status)
            <button wire:click="$set('status', '')" class="badge badge-neutral hover:bg-zinc-200 transition">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Clear
            </button>
            @endif
        </div>
    </div>

    {{-- Search --}}
    <div class="card p-4 mb-4">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search" type="text"
                   placeholder="Search by PO ref or supplier…"
                   class="input pl-9"/>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>PO Ref</th>
                        <th>Supplier</th>
                        <th>Status</th>
                        <th class="text-right">Total</th>
                        <th>Ordered</th>
                        <th>Received</th>
                        <th class="text-right">Approval</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->purchaseOrders as $po)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs text-zinc-500 whitespace-nowrap">{{ $po->ref_number }}</td>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $po->supplier?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="badge {{ $statusColors[$po->status] ?? 'badge-neutral' }}">
                                {{ $statusLabels[$po->status] ?? $po->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-zinc-900">
                            ₦{{ number_format($po->total_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3 text-zinc-500 text-xs">
                            {{ $po->ordered_at?->format('d M Y') ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-zinc-500 text-xs">
                            {{ $po->received_at?->format('d M Y') ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <livewire:workflow.approval-action :approvable="$po" :key="'poa-'.$po->id" />
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <button class="btn-link">
                                    View
                                </button>
                                @if($po->status === 'draft')
                                <button class="btn-link text-red-600 hover:text-red-800">
                                    Edit
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            No purchase orders found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->purchaseOrders->hasPages())
        <div class="px-4 py-3 border-t border-zinc-100">
            {{ $this->purchaseOrders->links() }}
        </div>
        @endif
    </div>
</div>
