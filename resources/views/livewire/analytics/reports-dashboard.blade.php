<div>
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="page-title">Reports &amp; Analytics</h2>
            <p class="page-subtitle">Business performance overview</p>
        </div>
        <div class="flex items-center gap-2">
            @foreach(['month' => 'This Month', 'quarter' => 'Quarter', 'year' => 'Year'] as $key => $label)
            <button wire:click="$set('period', '{{ $key }}')"
                    class="px-3 py-1.5 text-xs font-medium rounded-md transition
                           {{ $period === $key ? 'bg-zinc-900 text-white' : 'bg-white border border-zinc-200 text-zinc-600 hover:bg-zinc-50' }}">
                {{ $label }}
            </button>
            @endforeach
        </div>
    </div>

    {{-- KPI cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
        @php
        $kpis = $this->kpis;
        $cards = [
            ['label' => 'Revenue', 'value' => '₦' . number_format($kpis['revenue'] / 100, 0), 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Expenses', 'value' => '₦' . number_format($kpis['expenses'] / 100, 0), 'color' => 'text-red-600', 'bg' => 'bg-red-50', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
            ['label' => 'Profit', 'value' => '₦' . number_format($kpis['profit'] / 100, 0), 'color' => $kpis['profit'] >= 0 ? 'text-blue-600' : 'text-red-600', 'bg' => $kpis['profit'] >= 0 ? 'bg-blue-50' : 'bg-red-50', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
            ['label' => 'Open Jobs', 'value' => $kpis['open_jobs'], 'color' => 'text-amber-600', 'bg' => 'bg-amber-50', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
            ['label' => 'Overdue Inv.', 'value' => $kpis['overdue_inv'], 'color' => 'text-orange-600', 'bg' => 'bg-orange-50', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
            ['label' => 'Low Stock', 'value' => $kpis['low_stock'], 'color' => 'text-purple-600', 'bg' => 'bg-purple-50', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ];
        @endphp

        @foreach($cards as $card)
        <div class="card p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-zinc-500 font-medium">{{ $card['label'] }}</p>
                    <p class="text-lg font-bold {{ $card['color'] }} mt-1">{{ $card['value'] }}</p>
                </div>
                <div class="w-9 h-9 rounded-md {{ $card['bg'] }} flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 {{ $card['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                    </svg>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Tab nav --}}
    <div class="flex gap-1 card p-1 mb-4 overflow-x-auto">
        @foreach(['revenue' => 'Revenue', 'jobs' => 'Job Orders', 'invoices' => 'Invoices', 'expenses' => 'Expenses', 'clients' => 'Top Clients'] as $key => $label)
        <button wire:click="$set('tab', '{{ $key }}')"
                class="flex-shrink-0 px-4 py-2 text-sm font-medium rounded-md transition
                       {{ $tab === $key ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
            {{ $label }}
        </button>
        @endforeach
    </div>

    {{-- Tab content --}}
    @if($tab === 'revenue')
    <div class="table-shell">
        <div class="px-4 py-3 border-b border-zinc-200">
            <h3 class="font-semibold text-zinc-900 text-sm">Payment Collections</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th class="text-right">Transactions</th>
                        <th class="text-right">Total (₦)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->revenueRows as $row)
                    <tr>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $row->label }}</td>
                        <td class="px-4 py-3 text-right text-zinc-600">{{ $row->txns }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-emerald-600">₦{{ number_format($row->total, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-4 py-10 text-center text-zinc-400">No revenue data for this period.</td></tr>
                    @endforelse
                </tbody>
                @if($this->revenueRows->count())
                <tfoot>
                    <tr class="bg-emerald-50 border-t-2 border-emerald-200">
                        <td class="px-4 py-3 font-bold text-zinc-900">Total</td>
                        <td class="px-4 py-3 text-right font-bold text-zinc-900">{{ $this->revenueRows->sum('txns') }}</td>
                        <td class="px-4 py-3 text-right font-bold text-emerald-700">₦{{ number_format($this->revenueRows->sum('total'), 2) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    @elseif($tab === 'jobs')
    <div class="table-shell">
        <div class="px-4 py-3 border-b border-zinc-200">
            <h3 class="font-semibold text-zinc-900 text-sm">Job Orders — Last 50</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Job #</th>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Due</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->jobsRows as $job)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $job->job_number }}</td>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $job->client?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $job->job_type ?: '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="badge badge-neutral">
                                {{ ucwords(str_replace('_', ' ', $job->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-zinc-500 text-xs">{{ $job->due_date?->format('d M Y') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-zinc-400">No jobs for this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @elseif($tab === 'invoices')
    <div class="table-shell">
        <div class="px-4 py-3 border-b border-zinc-200">
            <h3 class="font-semibold text-zinc-900 text-sm">Invoices — Last 50</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Client</th>
                        <th>Status</th>
                        <th class="text-right">Amount</th>
                        <th>Due</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->invoiceRows as $inv)
                    @php
                    $statusMap = ['draft'=>'badge-neutral','sent'=>'badge-info','paid'=>'badge-success','overdue'=>'badge-danger','cancelled'=>'badge-neutral'];
                    @endphp
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $inv->invoice_number }}</td>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $inv->client?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="badge {{ $statusMap[$inv->status] ?? 'badge-neutral' }}">
                                {{ ucfirst($inv->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-zinc-900">₦{{ number_format($inv->total_kobo / 100, 2) }}</td>
                        <td class="px-4 py-3 text-zinc-500 text-xs">{{ $inv->due_date?->format('d M Y') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-zinc-400">No invoices for this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @elseif($tab === 'expenses')
    <div class="table-shell">
        <div class="px-4 py-3 border-b border-zinc-200">
            <h3 class="font-semibold text-zinc-900 text-sm">Expenses — Last 50</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Reference</th>
                        <th class="text-right">Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->expenseRows as $exp)
                    <tr>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $exp->description }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $exp->category ?: '—' }}</td>
                        <td class="px-4 py-3 text-zinc-400 text-xs font-mono">{{ $exp->reference ?: '—' }}</td>
                        <td class="px-4 py-3 text-right font-medium text-red-600">₦{{ number_format($exp->amount_kobo / 100, 2) }}</td>
                        <td class="px-4 py-3 text-zinc-500 text-xs">{{ \Carbon\Carbon::parse($exp->expense_date)->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-zinc-400">No expenses for this period.</td></tr>
                    @endforelse
                </tbody>
                @if($this->expenseRows->count())
                <tfoot>
                    <tr class="bg-red-50 border-t-2 border-red-200">
                        <td colspan="3" class="px-4 py-3 font-bold text-zinc-900">Total Expenses</td>
                        <td class="px-4 py-3 text-right font-bold text-red-700">₦{{ number_format($this->expenseRows->sum(fn($e) => $e->amount_kobo) / 100, 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    @elseif($tab === 'clients')
    <div class="table-shell">
        <div class="px-4 py-3 border-b border-zinc-200">
            <h3 class="font-semibold text-zinc-900 text-sm">Top Clients by Revenue</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Company</th>
                        <th class="text-right">Revenue Paid</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->topClients as $i => $client)
                    <tr>
                        <td class="px-4 py-3 text-zinc-400 font-mono text-xs">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $client->name }}</td>
                        <td class="px-4 py-3 text-zinc-500">{{ $client->company ?: '—' }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-emerald-600">₦{{ number_format($client->paid_kobo / 100, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-zinc-400">No client data yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
