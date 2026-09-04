<?php

namespace App\Livewire\Workflow;

use App\Models\Approval;
use App\Services\WorkflowService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.ops')]
class ApprovalInbox extends Component
{
    use WithPagination;

    public string $view = 'pending'; // pending | history
    public string $reason = '';
    public ?int $rejectingId = null;

    public function updatingView(): void { $this->resetPage(); }

    #[Computed]
    public function myPermissions(): array
    {
        return auth()->user()->getAllPermissions()->pluck('name')->toArray();
    }

    #[Computed]
    public function pendingForMe()
    {
        return Approval::with(['approvable', 'requestedBy'])
            ->where('status', 'pending')
            ->whereIn('permission', $this->myPermissions)
            ->latest()
            ->paginate(15);
    }

    #[Computed]
    public function history()
    {
        return Approval::with(['approvable', 'requestedBy', 'actedBy'])
            ->whereIn('status', ['approved', 'rejected'])
            ->whereIn('permission', $this->myPermissions)
            ->latest('acted_at')
            ->paginate(15);
    }

    public function approve(int $approvalId, WorkflowService $workflow): void
    {
        try {
            $workflow->approve(Approval::findOrFail($approvalId), auth()->user());
            session()->flash('success', 'Approved.');
        } catch (\RuntimeException $e) {
            session()->flash('error', $e->getMessage());
        }
        unset($this->pendingForMe, $this->history);
    }

    public function startReject(int $approvalId): void
    {
        $this->rejectingId = $approvalId;
        $this->reason = '';
    }

    public function reject(WorkflowService $workflow): void
    {
        if (!$this->rejectingId) {
            return;
        }
        try {
            $workflow->reject(Approval::findOrFail($this->rejectingId), auth()->user(), $this->reason ?: null);
            session()->flash('success', 'Rejected.');
        } catch (\RuntimeException $e) {
            session()->flash('error', $e->getMessage());
        }
        $this->rejectingId = null;
        $this->reason = '';
        unset($this->pendingForMe, $this->history);
    }

    public function render()
    {
        return view('livewire.workflow.approval-inbox')
            ->title('Approvals');
    }
}
