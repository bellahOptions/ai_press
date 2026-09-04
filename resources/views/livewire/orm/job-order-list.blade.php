<div>
    @php
    $stageColors = [
        'pending_advance'    => 'bg-amber-50 text-amber-700 border-amber-200',
        'in_design'          => 'bg-blue-50 text-blue-700 border-blue-200',
        'material_allocation'=> 'bg-purple-50 text-purple-700 border-purple-200',
        'printing'           => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'finishing'          => 'bg-cyan-50 text-cyan-700 border-cyan-200',
        'qc'                 => 'bg-orange-50 text-orange-700 border-orange-200',
        'ready'              => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'dispatched'         => 'bg-teal-50 text-teal-700 border-teal-200',
        'closed'             => 'bg-zinc-100 text-zinc-600 border-zinc-200',
        'cancelled'          => 'bg-red-50 text-red-700 border-red-200',
    ];
    $stageLabels = [
        'pending_advance'    => 'Pending Advance',
        'in_design'          => 'In Design',
        'material_allocation'=> 'Materials',
        'printing'           => 'Printing',
        'finishing'          => 'Finishing',
        'qc'                 => 'QC',
        'ready'              => 'Ready',
        'dispatched'         => 'Dispatched',
        'closed'             => 'Closed',
        'cancelled'          => 'Cancelled',
    ];
    @endphp

    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Job Orders</h2>
            <p class="page-subtitle">Track production progress across all jobs</p>
        </div>
        <a href="{{ route('ops.jobs.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Job Order
        </a>
    </div>

    {{-- Stage summary pills --}}
    <div class="card p-4 mb-4">
        <p class="text-xs font-semibold text-zinc-500 uppercase tracking-widest mb-3">Stage Overview</p>
        <div class="flex flex-wrap gap-2">
            @foreach($stageLabels as $stage => $label)
            <button wire:click="$set('status', '{{ $stage }}')"
                    class="badge border {{ $stageColors[$stage] }} {{ $status === $stage ? 'ring-2 ring-offset-1 ring-current' : 'opacity-80 hover:opacity-100' }} transition cursor-pointer">
                {{ $label }}
                @if(!empty($this->stageCounts[$stage]))
                <span class="font-bold ml-1">{{ $this->stageCounts[$stage] }}</span>
                @else
                <span class="opacity-50 ml-1">0</span>
                @endif
            </button>
            @endforeach
            @if($status)
            <button wire:click="$set('status', '')" class="badge badge-neutral hover:bg-zinc-200 transition">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Clear
            </button>
            @endif
        </div>
    </div>

    {{-- Search filter --}}
    <div class="card p-4 mb-4">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search"
                   type="text"
                   placeholder="Search job # or client name…"
                   class="input pl-9"/>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Job #</th>
                        <th>Client</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Due Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->jobOrders as $job)
                    @php $isOverdue = $job->due_date && $job->due_date->isPast() && !in_array($job->status, ['closed', 'cancelled', 'dispatched']); @endphp
                    <tr class="{{ $isOverdue ? 'bg-red-50/40' : '' }}">
                        <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $job->job_number }}</td>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $job->client?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="badge border {{ $stageColors[$job->status] ?? 'bg-zinc-100 text-zinc-600 border-zinc-200' }}">
                                {{ $stageLabels[$job->status] ?? $job->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-zinc-600">{{ $job->assignedTo?->firstName ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if($job->due_date)
                                <span class="{{ $isOverdue ? 'text-red-600 font-semibold' : 'text-zinc-600' }}">
                                    {{ $job->due_date->format('d M Y') }}
                                    @if($isOverdue) <span class="text-xs">(overdue)</span> @endif
                                </span>
                            @else
                                <span class="text-zinc-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('ops.jobs.show', $job) }}" class="btn-link">View</a>
                                @if(!in_array($job->status, ['closed', 'cancelled']))
                                <a href="{{ route('ops.jobs.show', $job) }}" class="btn-link">Advance</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            No job orders found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->jobOrders->hasPages())
        <div class="px-4 py-3 border-t border-zinc-200">
            {{ $this->jobOrders->links() }}
        </div>
        @endif
    </div>
</div>
