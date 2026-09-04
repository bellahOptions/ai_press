<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('ops.suppliers.index') }}" class="text-sm text-zinc-500 hover:text-zinc-700 flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Suppliers
            </a>
            <h2 class="page-title">{{ $supplierId ? 'Edit Supplier' : 'New Supplier' }}</h2>
        </div>
    </div>

    <div class="card p-5 max-w-2xl">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="label">Supplier Name</label>
                <input type="text" wire:model="name" class="input" placeholder="e.g. Lagos Print Supplies Ltd">
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Contact Person</label>
                <input type="text" wire:model="contactPerson" class="input">
            </div>
            <div>
                <label class="label">Phone</label>
                <input type="text" wire:model="phone" class="input">
            </div>
            <div>
                <label class="label">Email</label>
                <input type="email" wire:model="email" class="input">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Status</label>
                <select wire:model="active" class="input">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="label">Address</label>
                <textarea wire:model="address" rows="2" class="input resize-none"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="label">Notes (optional)</label>
                <textarea wire:model="notes" rows="3" class="input resize-none"></textarea>
            </div>
        </div>
        <div class="mt-5 flex justify-end gap-2">
            <a href="{{ route('ops.suppliers.index') }}" class="btn-outline">Cancel</a>
            <button wire:click="save" wire:loading.attr="disabled" class="btn-primary">
                {{ $supplierId ? 'Save Changes' : 'Add Supplier' }}
            </button>
        </div>
    </div>
</div>
