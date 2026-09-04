<div>
    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
    </div>
    @endif

    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Materials</h2>
            <p class="page-subtitle">Manage inventory materials and stock levels</p>
        </div>
        <a href="{{ route('ops.inventory.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Material
        </a>
    </div>

    {{-- Filters --}}
    <div class="card p-4 mb-4 flex flex-col sm:flex-row gap-3 items-center">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search"
                   type="text"
                   placeholder="Search name or SKU…"
                   class="input pl-9"/>
        </div>
        <select wire:model.live="categoryId" class="input sm:w-48">
            <option value="">All Categories</option>
            @foreach($this->categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2 text-sm text-zinc-600 cursor-pointer whitespace-nowrap">
            <input wire:model.live="showLowStockOnly"
                   type="checkbox"
                   class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900/10"/>
            Low Stock Only
        </label>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th class="text-right">Unit Cost</th>
                        <th class="text-right">Stock</th>
                        <th class="text-right">Reorder At</th>
                        <th>Status</th>
                        <th>Supplier</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->materials as $material)
                    <tr class="{{ $material->isLowStock() ? 'bg-red-50/60' : '' }}">
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $material->name }}</td>
                        <td class="px-4 py-3 text-zinc-500 font-mono text-xs">{{ $material->sku }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $material->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-medium text-zinc-900">
                            ₦{{ number_format($material->unit_cost_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold {{ $material->isLowStock() ? 'text-red-600' : 'text-zinc-900' }}">
                            {{ number_format($material->current_stock, 2) }} {{ $material->unit }}
                        </td>
                        <td class="px-4 py-3 text-right text-zinc-500">
                            {{ number_format($material->reorder_threshold, 2) }} {{ $material->unit }}
                        </td>
                        <td class="px-4 py-3">
                            @if($material->isLowStock())
                            <span class="badge badge-danger">Low Stock</span>
                            @else
                            <span class="badge badge-success">OK</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-zinc-600">{{ $material->supplier?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('ops.inventory.adjust', $material) }}" class="btn-link">Adjust</a>
                                <a href="{{ route('ops.inventory.edit', $material) }}" class="btn-link">Edit</a>
                                <button wire:click="deleteMaterial({{ $material->id }})"
                                        wire:confirm="Delete {{ $material->name }}? This cannot be undone."
                                        class="btn-link text-red-600 hover:text-red-700">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                            </svg>
                            No materials found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->materials->hasPages())
        <div class="px-4 py-3 border-t border-zinc-200">
            {{ $this->materials->links() }}
        </div>
        @endif
    </div>
</div>
