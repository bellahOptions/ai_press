<div>
    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">{{ $clientId ? 'Edit Client' : 'New Client' }}</h2>
            <p class="page-subtitle">{{ $clientId ? 'Update client details' : 'Add a new client to the system' }}</p>
        </div>
        <a href="{{ route('ops.clients.index') }}" class="btn-outline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Clients
        </a>
    </div>

    <div class="card p-6">
        <form wire:submit="save" class="space-y-6">

            {{-- Row 1: Name + Company --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Full Name <span class="text-red-600">*</span></label>
                    <input wire:model="name" type="text" placeholder="John Doe"
                           class="input @error('name') border-red-400 @enderror"/>
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Company</label>
                    <input wire:model="company" type="text" placeholder="Acme Ltd" class="input"/>
                </div>
            </div>

            {{-- Row 2: Email + Phone --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Email</label>
                    <input wire:model="email" type="email" placeholder="john@example.com"
                           class="input @error('email') border-red-400 @enderror"/>
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Phone</label>
                    <input wire:model="phone" type="text" placeholder="+234 800 000 0000" class="input"/>
                </div>
            </div>

            {{-- Row 3: Segment + Lead Source --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Segment <span class="text-red-600">*</span></label>
                    <select wire:model="segment" class="input">
                        <option value="personal">Personal</option>
                        <option value="sme">SME</option>
                        <option value="corporate">Corporate</option>
                        <option value="government">Government</option>
                        <option value="ngo">NGO</option>
                    </select>
                </div>
                <div>
                    <label class="label">Lead Source <span class="text-red-600">*</span></label>
                    <select wire:model="lead_source" class="input">
                        <option value="walk_in">Walk-in</option>
                        <option value="referral">Referral</option>
                        <option value="instagram">Instagram</option>
                        <option value="facebook">Facebook</option>
                        <option value="google">Google</option>
                        <option value="website">Website</option>
                        <option value="whatsapp">WhatsApp</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>

            {{-- Address --}}
            <div>
                <label class="label">Address</label>
                <textarea wire:model="address" rows="2" placeholder="Street, City, State" class="input resize-none"></textarea>
            </div>

            {{-- Notes --}}
            <div>
                <label class="label">Notes</label>
                <textarea wire:model="notes" rows="3" placeholder="Any additional details…" class="input resize-none"></textarea>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-zinc-200">
                <a href="{{ route('ops.clients.index') }}" class="btn-ghost">Cancel</a>
                <button type="submit" wire:loading.attr="disabled" class="btn-primary">
                    <svg class="w-4 h-4" wire:loading fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Save Client
                </button>
            </div>
        </form>
    </div>
</div>
