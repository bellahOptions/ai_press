<?php

namespace App\Livewire\Workflow;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ActivityFeed extends Component
{
    use WithPagination;

    public ?string $subjectType = null;
    public ?int $subjectId = null;
    public bool $embedded = false;
    public string $event = '';

    public function mount(mixed $subject = null): void
    {
        if ($subject instanceof Model) {
            $this->subjectType = $subject->getMorphClass();
            $this->subjectId   = $subject->getKey();
            $this->embedded    = true;
        }
    }

    public function updatingEvent(): void { $this->resetPage(); }

    #[Computed]
    public function logs()
    {
        return ActivityLog::with(['causer', 'subject'])
            ->when($this->subjectType, fn ($q) => $q->where('subject_type', $this->subjectType)->where('subject_id', $this->subjectId))
            ->when($this->event, fn ($q) => $q->where('event', $this->event))
            ->latest()
            ->paginate($this->embedded ? 10 : 25);
    }

    #[Computed]
    public function eventTypes(): array
    {
        return ActivityLog::query()->distinct()->orderBy('event')->pluck('event')->toArray();
    }

    #[Layout('layouts.ops')]
    public function render()
    {
        return view('livewire.workflow.activity-feed')
            ->title('Activity Log');
    }
}
