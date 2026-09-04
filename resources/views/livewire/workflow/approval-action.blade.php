<div class="flex items-center justify-end gap-1.5" wire:key="approval-{{ $approvableType }}-{{ $approvableId }}">
    @if(!$this->chainConfigured)
        <span class="text-xs text-zinc-300">—</span>
    @else
        @php $latest = $this->latestApproval; @endphp

        @if(!$latest)
            <button wire:click="request" class="btn-link">Request Approval</button>

        @elseif($latest->status === 'pending')
            <span class="badge badge-pending">Step {{ $latest->step }}/{{ $latest->total_steps }} Pending</span>

            @can($latest->permission)
                @if(!$rejecting)
                    <button wire:click="approve" class="btn-link text-green-600 hover:text-green-800">Approve</button>
                    <button wire:click="startReject" class="btn-link text-red-600 hover:text-red-800">Reject</button>
                @else
                    <div class="flex items-center gap-1">
                        <input type="text" wire:model="reason" placeholder="Reason…"
                               class="input !py-1 !text-xs w-28" />
                        <button wire:click="reject" class="btn-link text-red-600">Confirm</button>
                        <button wire:click="cancelReject" class="btn-link text-zinc-400">Cancel</button>
                    </div>
                @endif
            @endcan

        @elseif($latest->status === 'approved')
            <span class="badge badge-success">Approved</span>

        @elseif($latest->status === 'rejected')
            <span class="badge badge-danger">Rejected</span>
            <button wire:click="request" class="btn-link">Re-request</button>
        @endif
    @endif
</div>
