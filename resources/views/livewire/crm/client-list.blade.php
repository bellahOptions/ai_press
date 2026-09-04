<div>
    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Clients</h2>
            <p class="page-subtitle">Manage your client database</p>
        </div>
        <a href="{{ route('ops.clients.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Client
        </a>
    </div>

    {{-- Filters --}}
    <div class="card p-4 mb-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input wire:model.live.debounce.400ms="search"
                   type="text"
                   placeholder="Search name, email, phone, company…"
                   class="input pl-9"/>
        </div>
        <select wire:model.live="segment" class="input sm:w-48">
            <option value="">All Segments</option>
            <option value="personal">Personal</option>
            <option value="sme">SME</option>
            <option value="corporate">Corporate</option>
            <option value="government">Government</option>
            <option value="ngo">NGO</option>
        </select>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Segment</th>
                        <th>CLV</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->clients as $client)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-zinc-100 flex items-center justify-center text-zinc-600 font-semibold text-xs flex-shrink-0">
                                    {{ strtoupper(substr($client->name, 0, 1)) }}
                                </div>
                                <span class="font-medium text-zinc-900">{{ $client->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-zinc-600">{{ $client->company ?: '—' }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $client->email ?: '—' }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $client->phone ?: '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="badge badge-info capitalize">
                                {{ str_replace('_', ' ', $client->segment) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $client->clv_naira }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('ops.clients.show', $client) }}" class="btn-link">View</a>
                                <a href="{{ route('ops.clients.edit', $client) }}" class="btn-link">Edit</a>
                                <button wire:click="deleteClient({{ $client->id }})"
                                        wire:confirm="Delete {{ $client->name }}? This cannot be undone."
                                        class="btn-link text-red-600 hover:text-red-700">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            No clients found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->clients->hasPages())
        <div class="px-4 py-3 border-t border-zinc-200">
            {{ $this->clients->links() }}
        </div>
        @endif
    </div>
</div>
