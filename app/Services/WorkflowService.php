<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\Task;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class WorkflowService
{
    /**
     * Start (or restart) an approval chain for a model, based on config('workflow.approval_chains').
     */
    public function requestApproval(Model $model, User $requestedBy, ?string $comment = null): Approval
    {
        $chain = config('workflow.approval_chains.' . get_class($model), []);

        if (empty($chain)) {
            throw new RuntimeException('No approval chain configured for ' . get_class($model));
        }

        $approval = Approval::create([
            'approvable_type' => $model->getMorphClass(),
            'approvable_id'   => $model->getKey(),
            'requested_by'    => $requestedBy->id,
            'permission'      => $chain[0],
            'step'            => 1,
            'total_steps'     => count($chain),
            'status'          => 'pending',
            'comment'         => $comment,
        ]);

        Activity::log($model, 'approval_requested', "Approval requested by {$requestedBy->full_name}", [
            'approval_id' => $approval->id,
        ]);

        return $approval;
    }

    public function approve(Approval $approval, User $actor, ?string $comment = null): Approval
    {
        if ($approval->status !== 'pending') {
            throw new RuntimeException('This approval step has already been actioned.');
        }

        if (!$actor->can($approval->permission)) {
            throw new RuntimeException('You do not have permission to approve this step.');
        }

        $approval->update([
            'status'   => 'approved',
            'comment'  => $comment,
            'acted_by' => $actor->id,
            'acted_at' => now(),
        ]);

        $model = $approval->approvable;

        Activity::log($model, 'approved', "Step {$approval->step}/{$approval->total_steps} approved by {$actor->full_name}", [
            'approval_id' => $approval->id,
            'comment'     => $comment,
        ]);

        // Advance to next step if there is one
        if ($approval->step < $approval->total_steps) {
            $chain = config('workflow.approval_chains.' . $approval->approvable_type, []);
            $next  = Approval::create([
                'approvable_type' => $approval->approvable_type,
                'approvable_id'   => $approval->approvable_id,
                'requested_by'    => $approval->requested_by,
                'permission'      => $chain[$approval->step] ?? $approval->permission,
                'step'            => $approval->step + 1,
                'total_steps'     => $approval->total_steps,
                'status'          => 'pending',
            ]);

            return $next;
        }

        // Fully approved
        if ($model && method_exists($model, 'onFullyApproved')) {
            $model->onFullyApproved();
        }

        Activity::log($model, 'fully_approved', 'Fully approved through all steps');

        return $approval;
    }

    public function reject(Approval $approval, User $actor, ?string $comment = null): Approval
    {
        if ($approval->status !== 'pending') {
            throw new RuntimeException('This approval step has already been actioned.');
        }

        if (!$actor->can($approval->permission)) {
            throw new RuntimeException('You do not have permission to reject this step.');
        }

        $approval->update([
            'status'   => 'rejected',
            'comment'  => $comment,
            'acted_by' => $actor->id,
            'acted_at' => now(),
        ]);

        $model = $approval->approvable;

        Activity::log($model, 'rejected', "Rejected at step {$approval->step}/{$approval->total_steps} by {$actor->full_name}", [
            'approval_id' => $approval->id,
            'comment'     => $comment,
        ]);

        if ($model && method_exists($model, 'onRejected')) {
            $model->onRejected($comment);
        }

        return $approval;
    }

    public function assignTask(array $data, User $assignedBy): Task
    {
        $task = Task::create([...$data, 'assigned_by' => $assignedBy->id]);

        Activity::log($task->taskable, 'task_assigned', "Task \"{$task->title}\" assigned" . ($task->assignee ? " to {$task->assignee->full_name}" : ''), [
            'task_id' => $task->id,
        ]);

        return $task;
    }

    public function completeTask(Task $task, User $actor): Task
    {
        $task->update(['status' => 'done', 'completed_at' => now()]);

        Activity::log($task->taskable, 'task_completed', "Task \"{$task->title}\" completed by {$actor->full_name}", [
            'task_id' => $task->id,
        ]);

        return $task;
    }
}
