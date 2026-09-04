<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('ops.expenses.index') }}" class="text-sm text-zinc-500 hover:text-zinc-700 flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Expenses
            </a>
            <h2 class="page-title">{{ $expenseId ? 'Edit Expense' : 'New Expense' }}</h2>
        </div>
    </div>

    <div class="card p-5 max-w-2xl">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="label">Description</label>
                <input type="text" wire:model="description" class="input" placeholder="e.g. Vinyl roll purchase">
                @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Category</label>
                <select wire:model="categoryId" class="input">
                    <option value="0">Select category</option>
                    @foreach($this->categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('categoryId') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Amount (₦)</label>
                <input type="number" step="0.01" min="0" wire:model="amount" class="input">
                @error('amount') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Vendor (optional)</label>
                <input type="text" wire:model="vendor" class="input">
            </div>
            <div>
                <label class="label">Date</label>
                <input type="date" wire:model="expenseDate" class="input">
                @error('expenseDate') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="label">Related Job Order (optional)</label>
                <select wire:model="jobOrderId" class="input">
                    <option value="">None</option>
                    @foreach($this->jobOrders as $job)
                    <option value="{{ $job->id }}">{{ $job->job_number }} — {{ $job->client?->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="label">Notes (optional)</label>
                <textarea wire:model="notes" rows="3" class="input resize-none"></textarea>
            </div>
        </div>
        <div class="mt-5 flex justify-end gap-2">
            <a href="{{ route('ops.expenses.index') }}" class="btn-outline">Cancel</a>
            <button wire:click="save" wire:loading.attr="disabled" class="btn-primary">
                {{ $expenseId ? 'Save Changes' : 'Record Expense' }}
            </button>
        </div>
    </div>
</div>
