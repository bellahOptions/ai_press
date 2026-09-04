<div>
    @php
    $eventColors = [
        'created'            => 'bg-green-500',
        'updated'            => 'bg-blue-500',
        'deleted'            => 'bg-red-500',
        'status_changed'     => 'bg-purple-500',
        'converted'          => 'bg-teal-500',
        'approval_requested' => 'bg-amber-500',
        'approved'           => 'bg-green-500',
        'fully_approved'     => 'bg-green-600',
        'rejected'           => 'bg-red-500',
        'task_assigned'      => 'bg-indigo-500',
        'task_completed'     => 'bg-green-500',
    ];
    @endphp

    @if(!$embedded)
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-zinc-900">Activity Log</h2>
            <p class="text-sm text-zinc-500 mt-0.5">System-wide audit trail</p>
        </div>
        <select wire:model.live="event" class="input w-48">
            <option value="">All Events</option>
            @foreach($this->eventTypes as $type)
            <option value="{{ $type }}">{{ ucwords(str_replace('_', ' ', $type)) }}</option>
            @endforeach
        </select>
    </div>
    @else
    <h3 class="text-sm font-bold text-zinc-700 mb-3">Activity</h3>
    @endif

    <div class="{{ $embedded ? '' : 'card p-4' }}">
        @if($this->logs->count())
        <div class="space-y-4 {{ $embedded ? 'max-h-80 overflow-y-auto' : '' }}">
            @foreach($this->logs as $log)
            <div class="relative pl-5">
                <div class="absolute left-0 top-1.5 w-2 h-2 rounded-full {{ $eventColors[$log->event] ?? 'bg-zinc-400' }} flex-shrink-0"></div>
                <p class="text-sm text-zinc-800">{{ $log->description }}</p>
                <p class="text-xs text-zinc-400 mt-0.5">
                    @if(!$embedded && $log->subject)
                        {{ class_basename($log->subject_type) }} &middot;
                    @endif
                    {{ $log->causer?->firstName ?? 'System' }} {{ $log->causer?->lastName }}
                    &middot; {{ $log->created_at->diffForHumans() }}
                </p>
            </div>
            @endforeach
        </div>
        @if(!$embedded && $this->logs->hasPages())
        <div class="pt-4 mt-4 border-t border-zinc-100">{{ $this->logs->links() }}</div>
        @endif
        @else
        <p class="text-sm text-zinc-400 text-center py-6">No activity recorded yet.</p>
        @endif
    </div>
</div>
