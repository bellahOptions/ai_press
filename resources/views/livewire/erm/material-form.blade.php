<div>
    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">{{ $materialId ? 'Edit Material' : 'Add Material' }}</h2>
            <p class="page-subtitle">{{ $materialId ? 'Update material details' : 'Add a new item to inventory' }}</p>
        </div>
        <a href="{{ route('ops.inventory.index') }}" class="btn-outline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Inventory
        </a>
    </div>

    <div class="card p-6">
        <form wire:submit="save" class="space-y-6">

            {{-- Row 1: Name + SKU --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Material Name <span class="text-red-600">*</span></label>
                    <input wire:model="name" type="text" placeholder="e.g. Premium Flex (500gsm)"
                           class="input @error('name') border-red-400 @enderror"/>
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">SKU / Code</label>
                    <input wire:model="sku" type="text" placeholder="e.g. FLEX-500-BLK" class="input"/>
                </div>
            </div>

            {{-- Row 2: Category + Supplier --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Category</label>
                    <select wire:model="category_id" class="input">
                        <option value="">— Select category —</option>
                        @foreach($this->categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Supplier</label>
                    <select wire:model="supplier_id" class="input">
                        <option value="">— No supplier —</option>
                        @foreach($this->suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Row 3: Unit + Unit Cost --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Unit of Measure <span class="text-red-600">*</span></label>
                    <select wire:model="unit" class="input">
                        <option value="pcs">Pieces (pcs)</option>
                        <option value="metres">Metres (m)</option>
                        <option value="sqm">Sq. Metres (m²)</option>
                        <option value="rolls">Rolls</option>
                        <option value="sheets">Sheets</option>
                        <option value="litres">Litres (L)</option>
                        <option value="kg">Kilograms (kg)</option>
                        <option value="reams">Reams</option>
                        <option value="boxes">Boxes</option>
                    </select>
                </div>
                <div>
                    <label class="label">Unit Cost (₦)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400 text-sm">₦</span>
                        <input wire:model="unit_cost_naira" type="number" step="0.01" min="0" placeholder="0.00"
                               class="input pl-7"/>
                    </div>
                </div>
            </div>

            {{-- Row 4: Stock + Reorder --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Current Stock <span class="text-red-600">*</span></label>
                    <input wire:model="current_stock" type="number" step="0.001" min="0" placeholder="0"
                           class="input @error('current_stock') border-red-400 @enderror"/>
                    @error('current_stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Reorder Level <span class="text-red-600">*</span></label>
                    <input wire:model="reorder_threshold" type="number" step="0.001" min="0" placeholder="0"
                           class="input @error('reorder_threshold') border-red-400 @enderror"/>
                    <p class="mt-1 text-xs text-zinc-400">Alert triggers when stock falls at or below this level</p>
                    @error('reorder_threshold') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="label">Description</label>
                <textarea wire:model="description" rows="2" placeholder="Additional details about this material…"
                          class="input resize-none"></textarea>
            </div>

            {{-- Active toggle --}}
            <div class="flex items-center gap-3">
                <input wire:model="active" type="checkbox" id="activeToggle"
                       class="h-4 w-4 text-zinc-900 border-zinc-300 rounded focus:ring-zinc-900/10">
                <label for="activeToggle" class="text-sm font-medium text-zinc-700">Active (visible in inventory)</label>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-zinc-200">
                <a href="{{ route('ops.inventory.index') }}" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4 animate-spin hidden" wire:loading wire:target="save" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    {{ $materialId ? 'Update Material' : 'Add to Inventory' }}
                </button>
            </div>
        </form>
    </div>
</div>
