<?php

namespace App\Livewire\Workflow;

use App\Models\JobOrder;
use App\Models\Task;
use App\Models\User;
use App\Services\WorkflowService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class TaskBoard extends Component
{
    use WithPagination;

    // When embedded on a record's page (e.g. a job order), scope to just that record
    public ?string $taskableType = null;
    public ?int $taskableId = null;
    public bool $embedded = false;

    public string $view = 'mine'; // mine | all
    public string $status = '';

    // Quick-create form
    public bool $showForm = false;
    public string $title = '';
    public string $description = '';
    public ?int $assignedTo = null;
    public string $priority = 'medium';
    public string $dueDate = '';
    public ?int $jobOrderId = null;

    public function mount(?string $taskableType = null, ?int $taskableId = null): void
    {
        $this->taskableType = $taskableType;
        $this->taskableId   = $taskableId;
        $this->embedded     = (bool) $taskableType;
        if ($this->embedded) {
            $this->view = 'all';
        }
    }

    public function updatingView(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }

    #[Computed]
    public function tasksQuery()
    {
        return Task::query()
            ->with(['assignee', 'assigner', 'taskable'])
            ->when($this->taskableType, fn ($q) => $q->where('taskable_type', $this->taskableType)->where('taskable_id', $this->taskableId))
            ->when(!$this->embedded && $this->view === 'mine', fn ($q) => $q->where('assigned_to', auth()->id()))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderByRaw("FIELD(status, 'pending','in_progress','done','cancelled')")
            ->orderBy('due_date');
    }

    #[Computed]
    public function tasks()
    {
        return $this->tasksQuery->paginate(15);
    }

    #[Computed]
    public function myPendingCount(): int
    {
        return Task::where('assigned_to', auth()->id())
            ->whereIn('status', ['pending', 'in_progress'])
            ->count();
    }

    #[Computed]
    public function staff()
    {
        return User::orderBy('firstName')->get();
    }

    #[Computed]
    public function jobOrders()
    {
        return JobOrder::whereNotIn('status', ['closed', 'cancelled'])->latest()->limit(50)->get();
    }

    public function toggleForm(): void
    {
        $this->showForm = !$this->showForm;
    }

    public function createTask(WorkflowService $workflow): void
    {
        $this->validate([
            'title'      => 'required|string|max:255',
            'assignedTo' => 'nullable|exists:users,id',
            'priority'   => 'required|in:low,medium,high',
            'dueDate'    => 'nullable|date',
        ]);

        $taskableType = $this->taskableType;
        $taskableId   = $this->taskableId;

        if (!$taskableType && $this->jobOrderId) {
            $taskableType = JobOrder::class;
            $taskableId   = $this->jobOrderId;
        }

        $workflow->assignTask([
            'title'         => $this->title,
            'description'   => $this->description ?: null,
            'taskable_type' => $taskableType,
            'taskable_id'   => $taskableId,
            'assigned_to'   => $this->assignedTo,
            'priority'      => $this->priority,
            'due_date'      => $this->dueDate ?: null,
        ], auth()->user());

        $this->reset(['title', 'description', 'assignedTo', 'dueDate', 'jobOrderId']);
        $this->priority = 'medium';
        $this->showForm = false;
        unset($this->tasks, $this->myPendingCount);

        session()->flash('success', 'Task created.');
    }

    public function complete(int $taskId, WorkflowService $workflow): void
    {
        $task = Task::findOrFail($taskId);
        $workflow->completeTask($task, auth()->user());
        unset($this->tasks, $this->myPendingCount);
    }

    public function cancel(int $taskId): void
    {
        Task::whereKey($taskId)->update(['status' => 'cancelled']);
        unset($this->tasks, $this->myPendingCount);
    }

    #[Layout('layouts.ops')]
    public function render()
    {
        return view('livewire.workflow.task-board')
            ->title('Tasks');
    }
}
