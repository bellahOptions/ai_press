<div>
    @php
    $statusColors = [
        'new'       => 'badge-neutral',
        'contacted' => 'badge-info',
        'qualified' => 'badge-pending',
        'quoted'    => 'badge-info',
        'converted' => 'badge-success',
        'lost'      => 'badge-danger',
    ];
    @endphp

    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Leads</h2>
            <p class="page-subtitle">Track and convert sales leads</p>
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
                   placeholder="Search lead #, name, company…"
                   class="input pl-9"/>
        </div>
        <select wire:model.live="status" class="input sm:w-44">
            <option value="">All Statuses</option>
            <option value="new">New</option>
            <option value="contacted">Contacted</option>
            <option value="qualified">Qualified</option>
            <option value="quoted">Quoted</option>
            <option value="converted">Converted</option>
            <option value="lost">Lost</option>
        </select>
        <select wire:model.live="source" class="input sm:w-44">
            <option value="">All Sources</option>
            <option value="walk_in">Walk-in</option>
            <option value="referral">Referral</option>
            <option value="instagram">Instagram</option>
            <option value="facebook">Facebook</option>
            <option value="google">Google</option>
            <option value="website">Website</option>
            <option value="whatsapp">WhatsApp</option>
            <option value="other">Other</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Lead #</th>
                        <th>Name</th>
                        <th>Source</th>
                        <th>Status</th>
                        <th>Job Type</th>
                        <th>Assigned To</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->leads as $lead)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $lead->lead_number }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-zinc-900">{{ $lead->name }}</div>
                            @if($lead->company)
                                <div class="text-xs text-zinc-400">{{ $lead->company }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 capitalize text-zinc-600">{{ str_replace('_', ' ', $lead->source) }}</td>
                        <td class="px-4 py-3">
                            <span class="badge {{ $statusColors[$lead->status] ?? 'badge-neutral' }} capitalize">
                                {{ str_replace('_', ' ', $lead->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-zinc-600">{{ $lead->job_type ?: '—' }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $lead->assignedTo?->firstName ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                @if($lead->status !== 'converted')
                                <button wire:click="convertToClient({{ $lead->id }})"
                                        wire:confirm="Convert {{ $lead->name }} to a client?"
                                        class="btn-link text-emerald-600 hover:text-emerald-700">
                                    Convert
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            No leads found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->leads->hasPages())
        <div class="px-4 py-3 border-t border-zinc-200">
            {{ $this->leads->links() }}
        </div>
        @endif
    </div>
</div>
