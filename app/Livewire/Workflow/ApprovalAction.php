<?php

namespace App\Livewire\Workflow;

use App\Models\Approval;
use App\Services\WorkflowService;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ApprovalAction extends Component
{
    public string $approvableType;
    public int $approvableId;
    public bool $rejecting = false;
    public string $reason = '';

    public function mount(Model $approvable): void
    {
        $this->approvableType = $approvable->getMorphClass();
        $this->approvableId   = $approvable->getKey();
    }

    #[Computed]
    public function approvable(): ?Model
    {
        return $this->approvableType::find($this->approvableId);
    }

    #[Computed]
    public function chainConfigured(): bool
    {
        return !empty(config('workflow.approval_chains.' . $this->approvableType, []));
    }

    #[Computed]
    public function pending(): ?Approval
    {
        return Approval::where('approvable_type', $this->approvableType)
            ->where('approvable_id', $this->approvableId)
            ->where('status', 'pending')
            ->latest()
            ->first();
    }

    #[Computed]
    public function latestApproval(): ?Approval
    {
        return Approval::where('approvable_type', $this->approvableType)
            ->where('approvable_id', $this->approvableId)
            ->latest()
            ->first();
    }

    public function request(WorkflowService $workflow): void
    {
        $workflow->requestApproval($this->approvable, auth()->user());
        unset($this->pending, $this->latestApproval);
        session()->flash('success', 'Approval requested.');
    }

    public function approve(WorkflowService $workflow): void
    {
        $pending = $this->pending;
        if (!$pending) {
            return;
        }
        try {
            $workflow->approve($pending, auth()->user());
            unset($this->pending, $this->latestApproval);
            session()->flash('success', 'Approved.');
        } catch (\RuntimeException $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function startReject(): void
    {
        $this->rejecting = true;
    }

    public function cancelReject(): void
    {
        $this->rejecting = false;
        $this->reason = '';
    }

    public function reject(WorkflowService $workflow): void
    {
        $pending = $this->pending;
        if (!$pending) {
            return;
        }
        try {
            $workflow->reject($pending, auth()->user(), $this->reason ?: null);
            $this->rejecting = false;
            $this->reason = '';
            unset($this->pending, $this->latestApproval);
            session()->flash('success', 'Rejected.');
        } catch (\RuntimeException $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.workflow.approval-action');
    }
}
