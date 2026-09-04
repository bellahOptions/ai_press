<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('ops.dispatch.index') }}" class="text-sm text-zinc-500 hover:text-zinc-700 flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Dispatch
            </a>
            <h2 class="page-title">Schedule Delivery</h2>
        </div>
    </div>

    <div class="card p-5 max-w-2xl">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="label">Job Order</label>
                <select wire:model="jobOrderId" class="input">
                    <option value="0">Select job order</option>
                    @foreach($this->jobOrders as $job)
                    <option value="{{ $job->id }}">{{ $job->job_number }} — {{ $job->client?->name }}</option>
                    @endforeach
                </select>
                @error('jobOrderId') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Type</label>
                <select wire:model="type" class="input">
                    <option value="delivery">Delivery</option>
                    <option value="pickup">Pickup</option>
                </select>
            </div>
            <div>
                <label class="label">Dispatch Officer (optional)</label>
                <select wire:model="dispatchOfficerId" class="input">
                    <option value="">Unassigned</option>
                    @foreach($this->staff as $user)
                    <option value="{{ $user->id }}">{{ $user->firstName }} {{ $user->lastName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Recipient Name</label>
                <input type="text" wire:model="recipientName" class="input">
            </div>
            <div>
                <label class="label">Recipient Phone</label>
                <input type="text" wire:model="recipientPhone" class="input">
            </div>
            <div class="sm:col-span-2">
                <label class="label">Address</label>
                <textarea wire:model="address" rows="2" class="input resize-none"></textarea>
            </div>
            <div>
                <label class="label">Scheduled For</label>
                <input type="datetime-local" wire:model="scheduledAt" class="input">
                @error('scheduledAt') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="label">Notes (optional)</label>
                <textarea wire:model="notes" rows="2" class="input resize-none"></textarea>
            </div>
        </div>
        <div class="mt-5 flex justify-end gap-2">
            <a href="{{ route('ops.dispatch.index') }}" class="btn-outline">Cancel</a>
            <button wire:click="save" wire:loading.attr="disabled" class="btn-primary">Schedule Delivery</button>
        </div>
    </div>
</div>
