<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('ops.staff.index') }}" class="text-sm text-zinc-500 hover:text-zinc-700 flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Staff
            </a>
            <h2 class="page-title">{{ $userId ? 'Edit Staff' : 'Add Staff' }}</h2>
        </div>
    </div>

    <div class="card p-5 max-w-2xl">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="label">First Name</label>
                <input type="text" wire:model="firstName" class="input">
                @error('firstName') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Last Name</label>
                <input type="text" wire:model="lastName" class="input">
                @error('lastName') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Email</label>
                <input type="email" wire:model="email" class="input">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Phone</label>
                <input type="text" wire:model="phone" class="input">
            </div>
            <div>
                <label class="label">Role</label>
                <select wire:model="role" class="input">
                    <option value="">No role</option>
                    @foreach($this->roles as $roleName)
                    <option value="{{ $roleName }}">{{ $roleName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Status</label>
                <select wire:model="status" class="input">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div>
                <label class="label">Department (optional)</label>
                <input type="text" wire:model="department" class="input">
            </div>
            <div>
                <label class="label">Employee ID (optional)</label>
                <input type="text" wire:model="employeeId" class="input">
            </div>
            <div class="sm:col-span-2">
                <label class="label">{{ $userId ? 'New Password (leave blank to keep current)' : 'Password' }}</label>
                <input type="password" wire:model="password" class="input">
                @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="mt-5 flex justify-end gap-2">
            <a href="{{ route('ops.staff.index') }}" class="btn-outline">Cancel</a>
            <button wire:click="save" wire:loading.attr="disabled" class="btn-primary">
                {{ $userId ? 'Save Changes' : 'Add Staff' }}
            </button>
        </div>
    </div>
</div>
