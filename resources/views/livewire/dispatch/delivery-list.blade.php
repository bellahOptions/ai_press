<div>
    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
    </div>
    @endif

    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Deliveries</h2>
            <p class="page-subtitle">Track and manage dispatch and pickups</p>
        </div>
        <a href="{{ route('ops.dispatch.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Delivery
        </a>
    </div>

    {{-- Filters --}}
    <div class="card p-4 mb-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search"
                   type="text" placeholder="Search job #, client, recipient…"
                   class="input pl-9"/>
        </div>
        <select wire:model.live="status" class="input sm:w-52">
            <option value="">All Statuses</option>
            <option value="scheduled">Scheduled</option>
            <option value="out_for_delivery">Out for Delivery</option>
            <option value="delivered">Delivered</option>
            <option value="failed">Failed</option>
            <option value="returned">Returned</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Job #</th>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Recipient</th>
                        <th>Scheduled</th>
                        <th>Delivered</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->deliveries as $delivery)
                    @php
                        $statusClasses = [
                            'scheduled'        => 'badge-info',
                            'out_for_delivery' => 'badge-pending',
                            'delivered'        => 'badge-success',
                            'failed'           => 'badge-danger',
                            'returned'         => 'badge-neutral',
                        ];
                        $statusLabels = [
                            'scheduled'        => 'Scheduled',
                            'out_for_delivery' => 'Out for Delivery',
                            'delivered'        => 'Delivered',
                            'failed'           => 'Failed',
                            'returned'         => 'Returned',
                        ];
                    @endphp
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-zinc-700">
                            {{ $delivery->jobOrder?->job_number ?? '—' }}
                        </td>
                        <td class="px-4 py-3 font-medium text-zinc-900">
                            {{ $delivery->jobOrder?->client?->name ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            @if($delivery->type === 'pickup')
                            <span class="badge badge-info">Pickup</span>
                            @else
                            <span class="badge badge-neutral">Delivery</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="badge {{ $statusClasses[$delivery->status] ?? 'badge-neutral' }}">
                                {{ $statusLabels[$delivery->status] ?? $delivery->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-zinc-600">
                            <div>{{ $delivery->recipient_name }}</div>
                            @if($delivery->recipient_phone)
                            <div class="text-xs text-zinc-400">{{ $delivery->recipient_phone }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-zinc-600">
                            {{ $delivery->scheduled_at?->format('d M Y, H:i') ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-zinc-600">
                            {{ $delivery->delivered_at?->format('d M Y, H:i') ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('ops.dispatch.show', $delivery) }}" class="btn-link">View</a>
                                @if(!in_array($delivery->status, ['delivered', 'cancelled', 'returned']))
                                <button wire:click="markDelivered({{ $delivery->id }})"
                                        wire:confirm="Mark this delivery as delivered?"
                                        class="btn-link text-emerald-600 hover:text-emerald-700">
                                    Mark Delivered
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                            </svg>
                            No deliveries found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->deliveries->hasPages())
        <div class="px-4 py-3 border-t border-zinc-200">
            {{ $this->deliveries->links() }}
        </div>
        @endif
    </div>
</div>
