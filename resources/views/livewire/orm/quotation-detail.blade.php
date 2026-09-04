<div>
    @php
    $statusColors = [
        'draft'    => 'badge-neutral',
        'sent'     => 'badge-info',
        'accepted' => 'badge-success',
        'rejected' => 'badge-danger',
        'expired'  => 'badge-pending',
    ];
    $q = $this->quotation;
    @endphp

    <div class="flex items-start justify-between mb-6">
        <div>
            <a href="{{ route('ops.quotations.index') }}" class="text-sm text-zinc-500 hover:text-zinc-700 flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Quotations
            </a>
            <h2 class="page-title font-mono">{{ $q->ref_number }}</h2>
            <div class="flex items-center gap-2 mt-1">
                <span class="text-sm text-zinc-600">{{ $q->client?->name }}</span>
                <span class="badge {{ $statusColors[$q->status] ?? 'badge-neutral' }} capitalize">{{ $q->status }}</span>
            </div>
        </div>
        <div class="text-right text-sm">
            <livewire:workflow.approval-action :approvable="$q" :key="'qda-'.$q->id" />
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 card overflow-hidden">
            <div class="px-4 py-3 border-b border-zinc-200 bg-zinc-50">
                <h3 class="text-sm font-semibold text-zinc-700">Line Items</h3>
            </div>
            <div class="divide-y divide-zinc-100">
                @forelse($q->items as $item)
                <div class="px-4 py-3 flex items-start justify-between gap-2">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-zinc-900">{{ $item->description }}</p>
                        <p class="text-xs text-zinc-500 mt-0.5">Qty: {{ $item->quantity }} × ₦{{ number_format($item->unit_price_kobo / 100, 2) }}</p>
                    </div>
                    <p class="text-sm font-semibold text-zinc-900 flex-shrink-0">₦{{ number_format($item->total_kobo / 100, 2) }}</p>
                </div>
                @empty
                <div class="px-4 py-8 text-center text-sm text-zinc-400">No line items.</div>
                @endforelse
            </div>
            <div class="px-4 py-3 bg-zinc-50 border-t border-zinc-100 space-y-1">
                <div class="flex justify-between text-xs text-zinc-500"><span>Subtotal</span><span>₦{{ number_format($q->subtotal_kobo / 100, 2) }}</span></div>
                <div class="flex justify-between text-xs text-zinc-500"><span>VAT ({{ $q->vat_percent }}%)</span><span>₦{{ number_format($q->vat_kobo / 100, 2) }}</span></div>
                <div class="flex justify-between text-sm font-bold text-zinc-900 pt-1"><span>Total</span><span>₦{{ number_format($q->total_kobo / 100, 2) }}</span></div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-4">
                <h3 class="text-sm font-semibold text-zinc-700 mb-3">Details</h3>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-zinc-500">Created by</dt><dd class="text-zinc-900 font-medium">{{ $q->createdBy?->firstName }}</dd></div>
                    <div class="flex justify-between"><dt class="text-zinc-500">Valid until</dt><dd class="text-zinc-900 font-medium">{{ $q->valid_until?->format('d M Y') ?? '—' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-zinc-500">Job order</dt><dd class="text-zinc-900 font-medium">{{ $q->jobOrder?->job_number ?? '—' }}</dd></div>
                </dl>
                @if($q->jobOrder)
                <a href="{{ route('ops.jobs.show', $q->jobOrder->id) }}" class="btn-link block mt-3">View job order →</a>
                @endif
            </div>
            <div class="card p-4">
                <livewire:workflow.activity-feed :subject="$q" :key="'qact-'.$q->id" />
            </div>
        </div>
    </div>
</div>
