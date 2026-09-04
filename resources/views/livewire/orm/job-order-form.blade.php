<div>
    {{-- Page header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">{{ $jobId ? 'Edit Job Order' : 'New Job Order' }}</h2>
            <p class="page-subtitle">{{ $jobId ? 'Update job details' : 'Create a new production job order' }}</p>
        </div>
        <a href="{{ route('ops.jobs.index') }}" class="btn-outline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Jobs
        </a>
    </div>

    <div class="card p-6">
        <form wire:submit="save" class="space-y-6">

            {{-- Row 1: Client + Quotation --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Client <span class="text-red-600">*</span></label>
                    <select wire:model.live="client_id" class="input @error('client_id') border-red-400 @enderror">
                        <option value="">— Select client —</option>
                        @foreach($this->clients as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}{{ $c->company ? ' ('.$c->company.')' : '' }}</option>
                        @endforeach
                    </select>
                    @error('client_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">
                        Linked Quotation
                        <span class="text-zinc-400 font-normal">(optional)</span>
                    </label>
                    <select wire:model="quotation_id" class="input" {{ !$client_id ? 'disabled' : '' }}>
                        <option value="">— None / walk-in —</option>
                        @foreach($this->quotations as $q)
                            <option value="{{ $q->id }}">
                                {{ $q->ref_number }} — ₦{{ number_format($q->total_kobo / 100, 2) }}
                                ({{ ucfirst($q->status) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Row 2: Job Type + Assigned To --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Job Type <span class="text-red-600">*</span></label>
                    <input wire:model="job_type" type="text"
                           placeholder="e.g. Flex Banner, Business Cards, Stickers…"
                           class="input @error('job_type') border-red-400 @enderror"/>
                    @error('job_type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Assigned Staff</label>
                    <select wire:model="assigned_to" class="input">
                        <option value="">— Unassigned —</option>
                        @foreach($this->staff as $u)
                            <option value="{{ $u->id }}">{{ $u->firstName }} {{ $u->lastName }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Row 3: Due Date + Advance % --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Due Date</label>
                    <input wire:model="due_date" type="date" class="input"/>
                </div>
                <div>
                    <label class="label">
                        Advance Required
                        <span class="text-zinc-400 font-normal ml-1">%</span>
                    </label>
                    <input wire:model="advance_percent" type="number" min="0" max="100" step="5" class="input"/>
                    <p class="mt-1 text-xs text-zinc-400">Percentage of invoice total required before dispatching</p>
                </div>
            </div>

            {{-- Specs --}}
            <div>
                <label class="label">Specifications</label>
                <textarea wire:model="specs" rows="3"
                          placeholder="Size, material, quantity, finishing, colours…"
                          class="input resize-none"></textarea>
            </div>

            {{-- Notes --}}
            <div>
                <label class="label">Internal Notes</label>
                <textarea wire:model="notes" rows="2"
                          placeholder="Production notes, special instructions…"
                          class="input resize-none"></textarea>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-zinc-200">
                <a href="{{ route('ops.jobs.index') }}" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4 animate-spin hidden" wire:loading wire:target="save"
                         fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    {{ $jobId ? 'Update Job Order' : 'Create Job Order' }}
                </button>
            </div>
        </form>
    </div>
</div>
