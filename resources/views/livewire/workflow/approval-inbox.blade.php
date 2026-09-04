<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-zinc-900">Approvals</h2>
            <p class="text-sm text-zinc-500 mt-0.5">Requests waiting on your sign-off</p>
        </div>
    </div>

    <div class="flex gap-1 bg-zinc-100 rounded-lg p-1 mb-4 w-fit">
        <button wire:click="$set('view', 'pending')" class="px-3 py-1.5 text-sm font-medium rounded-md transition {{ $view === 'pending' ? 'bg-white shadow-sm text-zinc-900' : 'text-zinc-500' }}">
            Pending
            @if($this->pendingForMe->total() > 0)
            <span class="ml-1 badge badge-pending">{{ $this->pendingForMe->total() }}</span>
            @endif
        </button>
        <button wire:click="$set('view', 'history')" class="px-3 py-1.5 text-sm font-medium rounded-md transition {{ $view === 'history' ? 'bg-white shadow-sm text-zinc-900' : 'text-zinc-500' }}">
            History
        </button>
    </div>

    <div class="card overflow-hidden">
        <div class="divide-y divide-zinc-100">
            @if($view === 'pending')
                @forelse($this->pendingForMe as $approval)
                <div class="px-4 py-3 flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-zinc-900">
                            {{ class_basename($approval->approvable_type) }}
                            {{ $approval->approvable->ref_number ?? $approval->approvable->job_number ?? '#' . $approval->approvable_id }}
                        </p>
                        <p class="text-xs text-zinc-500 mt-0.5">
                            Requested by {{ $approval->requestedBy?->firstName }} {{ $approval->requestedBy?->lastName }}
                            &middot; Step {{ $approval->step }}/{{ $approval->total_steps }}
                            &middot; {{ $approval->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        @if($rejectingId === $approval->id)
                        <input type="text" wire:model="reason" placeholder="Reason…" class="input !py-1 !text-xs w-36">
                        <button wire:click="reject" class="btn-link text-red-600">Confirm</button>
                        <button wire:click="$set('rejectingId', null)" class="btn-link text-zinc-400">Cancel</button>
                        @else
                        <button wire:click="approve({{ $approval->id }})" class="btn-link text-green-600 hover:text-green-800">Approve</button>
                        <button wire:click="startReject({{ $approval->id }})" class="btn-link text-red-600 hover:text-red-800">Reject</button>
                        @endif
                    </div>
                </div>
                @empty
                <div class="px-4 py-8 text-center text-sm text-zinc-400">Nothing pending your approval.</div>
                @endforelse
                @if($this->pendingForMe->hasPages())
                <div class="px-4 py-3 border-t border-zinc-100">{{ $this->pendingForMe->links() }}</div>
                @endif
            @else
                @forelse($this->history as $approval)
                <div class="px-4 py-3 flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-zinc-900">
                            {{ class_basename($approval->approvable_type) }}
                            {{ $approval->approvable->ref_number ?? $approval->approvable->job_number ?? '#' . $approval->approvable_id }}
                        </p>
                        <p class="text-xs text-zinc-500 mt-0.5">
                            Step {{ $approval->step }}/{{ $approval->total_steps }}
                            &middot; by {{ $approval->actedBy?->firstName }} {{ $approval->actedBy?->lastName }}
                            &middot; {{ $approval->acted_at?->diffForHumans() }}
                        </p>
                        @if($approval->comment)
                        <p class="text-xs text-zinc-500 mt-0.5 italic">"{{ $approval->comment }}"</p>
                        @endif
                    </div>
                    <span class="badge {{ $approval->status === 'approved' ? 'badge-success' : 'badge-danger' }} capitalize flex-shrink-0">{{ $approval->status }}</span>
                </div>
                @empty
                <div class="px-4 py-8 text-center text-sm text-zinc-400">No approval history yet.</div>
                @endforelse
                @if($this->history->hasPages())
                <div class="px-4 py-3 border-t border-zinc-100">{{ $this->history->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</div>
