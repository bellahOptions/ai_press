<?php

namespace App\Livewire\Orm;

use App\Models\Client;
use App\Models\JobOrder;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

#[Layout('layouts.ops')]
class JobOrderForm extends Component
{
    public ?int $jobId = null;

    public int|string $client_id      = '';
    public int|string $quotation_id   = '';
    public string     $job_type       = '';
    public string     $specs          = '';
    public string     $notes          = '';
    public string     $due_date       = '';
    public int|string $assigned_to    = '';
    public int        $advance_percent = 50;

    public function mount(?int $jobId = null): void
    {
        $this->jobId = $jobId;

        if ($jobId) {
            $job = JobOrder::findOrFail($jobId);
            $this->client_id       = $job->client_id ?? '';
            $this->quotation_id    = $job->quotation_id ?? '';
            $this->job_type        = $job->job_type ?? '';
            $this->specs           = $job->specs ?? '';
            $this->notes           = $job->notes ?? '';
            $this->due_date        = $job->due_date?->format('Y-m-d') ?? '';
            $this->assigned_to     = $job->assigned_to ?? '';
            $this->advance_percent = $job->advance_percent ?? 50;
        }
    }

    #[Computed]
    public function clients()
    {
        return Client::orderBy('name')->get(['id', 'name', 'company']);
    }

    #[Computed]
    public function quotations()
    {
        if (!$this->client_id) {
            return collect();
        }
        return Quotation::where('client_id', $this->client_id)
            ->whereIn('status', ['draft', 'sent', 'accepted'])
            ->whereDoesntHave('jobOrder')
            ->orderByDesc('created_at')
            ->get(['id', 'ref_number', 'total_kobo', 'status']);
    }

    #[Computed]
    public function staff()
    {
        return User::where('status', 'active')
            ->orWhereNull('status')
            ->orderBy('firstName')
            ->get(['id', 'firstName', 'lastName']);
    }

    public function updatedClientId(): void
    {
        $this->quotation_id = '';
        unset($this->quotations);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'client_id'       => 'required|exists:clients,id',
            'quotation_id'    => 'nullable|exists:quotations,id',
            'job_type'        => 'required|string|max:255',
            'specs'           => 'nullable|string',
            'notes'           => 'nullable|string',
            'due_date'        => 'nullable|date',
            'assigned_to'     => 'nullable|exists:users,id',
            'advance_percent' => 'required|integer|min:0|max:100',
        ]);

        // cast empty strings to null
        $validated['quotation_id'] = $validated['quotation_id'] ?: null;
        $validated['assigned_to']  = $validated['assigned_to']  ?: null;
        $validated['due_date']     = $validated['due_date']     ?: null;

        if ($this->jobId) {
            JobOrder::findOrFail($this->jobId)->update($validated);
            session()->flash('success', 'Job order updated.');
        } else {
            $year  = now()->format('Y');
            $count = JobOrder::whereYear('created_at', $year)->count() + 1;

            JobOrder::create(array_merge($validated, [
                'job_number' => 'ALET/JOB/' . $year . '/' . str_pad($count, 4, '0', STR_PAD_LEFT),
                'created_by' => Auth::id(),
                'status'     => 'pending_advance',
            ]));

            session()->flash('success', 'Job order created successfully.');
        }

        $this->redirect(route('ops.jobs.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.orm.job-order-form')
            ->title($this->jobId ? 'Edit Job Order' : 'New Job Order');
    }
}
