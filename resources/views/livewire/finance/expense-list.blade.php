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
            <h2 class="page-title">Expenses</h2>
            <p class="page-subtitle">Track and manage business expenses</p>
        </div>
        <a href="{{ route('ops.expenses.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Expense
        </a>
    </div>

    {{-- Filters + Total summary --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-4">
        <div class="lg:col-span-3 card p-4 flex flex-col sm:flex-row gap-3 flex-wrap">
            {{-- Search --}}
            <div class="relative flex-1 min-w-[180px]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
                <input wire:model.live.debounce.400ms="search"
                       type="text" placeholder="Search description, vendor…"
                       class="input pl-9"/>
            </div>
            {{-- Category --}}
            <select wire:model.live="categoryId" class="input min-w-[150px] sm:w-auto">
                <option value="">All Categories</option>
                @foreach($this->categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            {{-- Date From --}}
            <input wire:model.live="dateFrom" type="date" class="input sm:w-auto" title="From date"/>
            {{-- Date To --}}
            <input wire:model.live="dateTo" type="date" class="input sm:w-auto" title="To date"/>
        </div>

        {{-- Total card --}}
        <div class="card p-4 flex flex-col items-center justify-center text-center">
            <p class="text-xs text-zinc-500 uppercase tracking-wide font-semibold mb-1">Filter Total</p>
            <p class="text-2xl font-bold text-zinc-900">₦{{ number_format($this->totalKobo / 100, 2) }}</p>
            <p class="text-xs text-zinc-400 mt-0.5">Based on current filters</p>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Vendor</th>
                        <th class="text-right">Amount</th>
                        <th>Recorded By</th>
                        <th class="text-right">Approval</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($this->expenses as $expense)
                    <tr>
                        <td class="px-4 py-3 text-zinc-600">{{ $expense->expense_date?->format('d M Y') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="badge bg-violet-50 text-violet-700 border border-violet-200">
                                {{ $expense->category?->name ?? '—' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-zinc-800 font-medium">{{ $expense->description }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $expense->vendor ?: '—' }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-zinc-900">
                            ₦{{ number_format($expense->amount_kobo / 100, 2) }}
                        </td>
                        <td class="px-4 py-3 text-zinc-600">{{ $expense->recordedBy?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <livewire:workflow.approval-action :approvable="$expense" :key="'exa-'.$expense->id" />
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('ops.expenses.edit', $expense) }}" class="btn-link text-blue-600 hover:text-blue-800">
                                    Edit
                                </a>
                                <button wire:click="deleteExpense({{ $expense->id }})"
                                        wire:confirm="Delete this expense? This cannot be undone."
                                        class="btn-link text-red-600 hover:text-red-800">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-zinc-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                            </svg>
                            No expenses found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($this->expenses->hasPages())
        <div class="px-4 py-3 border-t border-zinc-100">
            {{ $this->expenses->links() }}
        </div>
        @endif
    </div>
</div>
