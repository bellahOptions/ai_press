<div>
    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Staff Management</h2>
            <p class="page-subtitle">All users and their assigned roles</p>
        </div>
        <a href="{{ route('ops.staff.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Staff
        </a>
    </div>

    {{-- Filters --}}
    <div class="card p-4 mb-4">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
                <input wire:model.live.debounce.400ms="search" type="text"
                       placeholder="Search by name or email…"
                       class="input pl-9"/>
            </div>
            <select wire:model.live="role" class="input sm:w-48">
                <option value="">All Roles</option>
                @foreach($this->roles as $roleName)
                    <option value="{{ $roleName }}">{{ $roleName }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Staff table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->staff as $user)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-md bg-zinc-900 flex items-center justify-center text-white text-xs font-semibold flex-shrink-0">
                                    {{ strtoupper(substr($user->firstName, 0, 1)) }}{{ strtoupper(substr($user->lastName, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-zinc-900">{{ $user->firstName }} {{ $user->lastName }}</p>
                                    @if($user->companyName)
                                        <p class="text-xs text-zinc-400">{{ $user->companyName }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-zinc-600">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @forelse($user->roles as $r)
                                    <span class="badge badge-neutral">{{ $r->name }}</span>
                                @empty
                                    @if($user->is_admin)
                                        <span class="badge badge-info">Admin</span>
                                    @else
                                        <span class="text-zinc-400 text-xs">No role</span>
                                    @endif
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @php $status = $user->status ?? 'active'; @endphp
                            <span class="badge {{ $status === 'active' ? 'badge-success' : 'badge-neutral' }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-zinc-400 text-xs">
                            {{ $user->created_at->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('ops.staff.edit', $user) }}" class="btn-link">Edit</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            No staff found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->staff->hasPages())
        <div class="px-4 py-3 border-t border-zinc-200">
            {{ $this->staff->links() }}
        </div>
        @endif
    </div>
</div>
