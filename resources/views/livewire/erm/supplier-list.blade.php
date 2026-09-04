<div>
    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif

    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Suppliers</h2>
            <p class="page-subtitle">Manage material suppliers</p>
        </div>
        <a href="{{ route('ops.suppliers.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Supplier
        </a>
    </div>

    {{-- Search --}}
    <div class="card p-4 mb-4">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search"
                   type="text"
                   placeholder="Search name, email, contact person…"
                   class="input pl-9"/>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Contact Person</th>
                        <th>Status</th>
                        <th class="text-right"># Materials</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->suppliers as $supplier)
                    <tr>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $supplier->name }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $supplier->email ?: '—' }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $supplier->phone ?: '—' }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $supplier->contact_person ?: '—' }}</td>
                        <td class="px-4 py-3">
                            @if($supplier->active)
                            <span class="badge badge-success">Active</span>
                            @else
                            <span class="badge badge-neutral">Inactive</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right text-zinc-700 font-medium">{{ $supplier->materials_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('ops.suppliers.edit', $supplier) }}" class="btn-link">Edit</a>
                                <button wire:click="toggleActive({{ $supplier->id }})"
                                        class="btn-link {{ $supplier->active ? 'text-amber-600 hover:text-amber-700' : 'text-emerald-600 hover:text-emerald-700' }}">
                                    {{ $supplier->active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            No suppliers found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->suppliers->hasPages())
        <div class="px-4 py-3 border-t border-zinc-200">
            {{ $this->suppliers->links() }}
        </div>
        @endif
    </div>
</div>
