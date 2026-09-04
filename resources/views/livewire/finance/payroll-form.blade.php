<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('ops.payroll.index') }}" class="text-sm text-zinc-500 hover:text-zinc-700 flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Payroll
            </a>
            <h2 class="page-title">New Payroll Entry</h2>
        </div>
    </div>

    <div class="card p-5 max-w-2xl">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="label">Staff Member</label>
                <select wire:model="userId" class="input">
                    <option value="0">Select staff</option>
                    @foreach($this->staff as $user)
                    <option value="{{ $user->id }}">{{ $user->firstName }} {{ $user->lastName }}</option>
                    @endforeach
                </select>
                @error('userId') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Period Start</label>
                <input type="date" wire:model="periodStart" class="input">
            </div>
            <div>
                <label class="label">Period End</label>
                <input type="date" wire:model="periodEnd" class="input">
                @error('periodEnd') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Gross Pay (₦)</label>
                <input type="number" step="0.01" min="0" wire:model="gross" class="input">
                @error('gross') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Deductions (₦)</label>
                <input type="number" step="0.01" min="0" wire:model="deductions" class="input">
            </div>
            <div class="sm:col-span-2">
                <label class="label">Notes (optional)</label>
                <textarea wire:model="notes" rows="3" class="input resize-none"></textarea>
            </div>
        </div>
        <div class="mt-5 flex justify-end gap-2">
            <a href="{{ route('ops.payroll.index') }}" class="btn-outline">Cancel</a>
            <button wire:click="save" wire:loading.attr="disabled" class="btn-primary">Create Entry</button>
        </div>
    </div>
</div>
