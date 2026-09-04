<div>
    @php
    $priorityColors = [
        'low'    => 'bg-zinc-100 text-zinc-600',
        'medium' => 'bg-blue-100 text-blue-700',
        'high'   => 'bg-red-100 text-red-700',
    ];
    $statusColors = [
        'pending'     => 'bg-amber-100 text-amber-700',
        'in_progress' => 'bg-blue-100 text-blue-700',
        'done'        => 'bg-green-100 text-green-700',
        'cancelled'   => 'bg-zinc-100 text-zinc-500',
    ];
    @endphp

    @if(!$embedded)
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-zinc-900">Tasks</h2>
            <p class="text-sm text-zinc-500 mt-0.5">Work assigned across the shop</p>
        </div>
        <button wire:click="toggleForm" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Task
        </button>
    </div>

    <div class="flex items-center gap-2 mb-4">
        <div class="flex gap-1 bg-zinc-100 rounded-lg p-1">
            <button wire:click="$set('view', 'mine')" class="px-3 py-1.5 text-sm font-medium rounded-md transition {{ $view === 'mine' ? 'bg-white shadow-sm text-zinc-900' : 'text-zinc-500' }}">
                My Tasks
                @if($this->myPendingCount > 0)
                <span class="ml-1 badge badge-pending">{{ $this->myPendingCount }}</span>
                @endif
            </button>
            <button wire:click="$set('view', 'all')" class="px-3 py-1.5 text-sm font-medium rounded-md transition {{ $view === 'all' ? 'bg-white shadow-sm text-zinc-900' : 'text-zinc-500' }}">
                All Tasks
            </button>
        </div>
        <select wire:model.live="status" class="input w-40">
            <option value="">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="done">Done</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>
    @else
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-bold text-zinc-700">Tasks</h3>
        <button wire:click="toggleForm" class="btn-link">{{ $showForm ? 'Cancel' : '+ Add Task' }}</button>
    </div>
    @endif

    @if($showForm)
    <div class="card p-4 mb-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="sm:col-span-2">
                <label class="label">Title</label>
                <input type="text" wire:model="title" class="input" placeholder="e.g. Follow up with client on artwork approval">
                @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="label">Description (optional)</label>
                <textarea wire:model="description" rows="2" class="input resize-none"></textarea>
            </div>
            <div>
                <label class="label">Assign To</label>
                <select wire:model="assignedTo" class="input">
                    <option value="">Unassigned</option>
                    @foreach($this->staff as $user)
                    <option value="{{ $user->id }}">{{ $user->firstName }} {{ $user->lastName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Priority</label>
                <select wire:model="priority" class="input">
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
            </div>
            <div>
                <label class="label">Due Date</label>
                <input type="date" wire:model="dueDate" class="input">
            </div>
            @if(!$embedded)
            <div>
                <label class="label">Related Job Order (optional)</label>
                <select wire:model="jobOrderId" class="input">
                    <option value="">None</option>
                    @foreach($this->jobOrders as $job)
                    <option value="{{ $job->id }}">{{ $job->job_number }} — {{ $job->client?->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
        </div>
        <div class="mt-3 flex justify-end">
            <button wire:click="createTask" class="btn-primary">Create Task</button>
        </div>
    </div>
    @endif

    <div class="card overflow-hidden">
        <div class="divide-y divide-zinc-100">
            @forelse($this->tasks as $task)
            <div class="px-4 py-3 flex items-start justify-between gap-3">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <p class="text-sm font-medium text-zinc-900 {{ $task->status === 'cancelled' ? 'line-through text-zinc-400' : '' }}">{{ $task->title }}</p>
                        <span class="badge {{ $priorityColors[$task->priority] }} capitalize">{{ $task->priority }}</span>
                        <span class="badge {{ $statusColors[$task->status] }} capitalize">{{ str_replace('_', ' ', $task->status) }}</span>
                        @if($task->is_overdue)
                        <span class="badge badge-danger">Overdue</span>
                        @endif
                    </div>
                    @if($task->description)
                    <p class="text-xs text-zinc-500 mt-1">{{ $task->description }}</p>
                    @endif
                    <p class="text-xs text-zinc-400 mt-1">
                        @if($task->assignee) Assigned to {{ $task->assignee->firstName }} @else Unassigned @endif
                        @if(!$embedded && $task->taskable) &middot; {{ class_basename($task->taskable) }} #{{ $task->taskable->job_number ?? $task->taskable_id }} @endif
                        @if($task->due_date) &middot; Due {{ $task->due_date->format('d M Y') }} @endif
                    </p>
                </div>
                @if(!in_array($task->status, ['done', 'cancelled']))
                <div class="flex items-center gap-2 flex-shrink-0">
                    <button wire:click="complete({{ $task->id }})" class="btn-link text-green-600 hover:text-green-800">Complete</button>
                    <button wire:click="cancel({{ $task->id }})" wire:confirm="Cancel this task?" class="btn-link text-zinc-400 hover:text-zinc-600">Cancel</button>
                </div>
                @endif
            </div>
            @empty
            <div class="px-4 py-8 text-center text-sm text-zinc-400">No tasks found.</div>
            @endforelse
        </div>

        @if(!$embedded && $this->tasks->hasPages())
        <div class="px-4 py-3 border-t border-zinc-100">
            {{ $this->tasks->links() }}
        </div>
        @endif
    </div>
</div>
