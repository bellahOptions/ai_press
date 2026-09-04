<div>
    {{-- Page header --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('ops.inventory.index') }}" class="btn-ghost !px-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="page-title">Stock Adjustment</h2>
            <p class="page-subtitle">Adjust stock for: <span class="font-medium text-zinc-700">{{ $material->name }}</span></p>
        </div>
    </div>

    <div class="max-w-xl">
        {{-- Material summary card --}}
        <div class="card p-5 mb-6 flex items-center justify-between">
            <div>
                <p class="text-xs text-zinc-500 uppercase tracking-wide font-semibold mb-1">Material</p>
                <p class="font-semibold text-zinc-900 text-lg">{{ $material->name }}</p>
                <p class="text-sm text-zinc-500 font-mono">{{ $material->sku }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-zinc-500 uppercase tracking-wide font-semibold mb-1">Current Stock</p>
                <p class="font-bold text-2xl {{ $material->isLowStock() ? 'text-red-600' : 'text-zinc-900' }}">
                    {{ number_format($material->current_stock, 2) }}
                </p>
                <p class="text-sm text-zinc-500">{{ $material->unit }}</p>
            </div>
        </div>

        {{-- Adjustment form --}}
        <div class="card p-6">
            <form wire:submit="save" class="space-y-5">

                {{-- Type --}}
                <div>
                    <label class="label">Adjustment Type <span class="text-red-600">*</span></label>
                    <select wire:model="type" class="input">
                        <option value="stock_in">Stock In (Add)</option>
                        <option value="stock_out">Stock Out (Remove)</option>
                        <option value="adjustment">Manual Adjustment (Remove)</option>
                    </select>
                    @error('type')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Quantity --}}
                <div>
                    <label class="label">
                        Quantity ({{ $material->unit }}) <span class="text-red-600">*</span>
                    </label>
                    <input wire:model="quantity"
                           type="number"
                           step="0.001"
                           min="0.001"
                           placeholder="0.00"
                           class="input"/>
                    @error('quantity')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Notes --}}
                <div>
                    <label class="label">Notes</label>
                    <textarea wire:model="notes"
                              rows="3"
                              placeholder="Reason for adjustment…"
                              class="input resize-none"></textarea>
                    @error('notes')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" wire:loading.attr="disabled" class="btn-primary flex-1 justify-center">
                        <span wire:loading.remove wire:target="save">Save Adjustment</span>
                        <span wire:loading wire:target="save">Saving…</span>
                    </button>
                    <a href="{{ route('ops.inventory.index') }}" class="btn-outline">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
