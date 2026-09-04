<?php

namespace App\Livewire\Dispatch;

use App\Models\Delivery;
use App\Models\JobOrder;
use App\Models\User;
use App\Support\Activity;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.ops')]
class DeliveryForm extends Component
{
    public int $jobOrderId = 0;
    public string $type = 'delivery';
    public ?int $dispatchOfficerId = null;
    public string $recipientName = '';
    public string $recipientPhone = '';
    public string $address = '';
    public string $scheduledAt = '';
    public string $notes = '';

    public function mount(): void
    {
        $this->scheduledAt = now()->addDay()->format('Y-m-d\TH:i');
    }

    #[Computed]
    public function jobOrders()
    {
        return JobOrder::with('client')
            ->whereNotIn('status', ['closed', 'cancelled'])
            ->latest()
            ->limit(50)
            ->get();
    }

    #[Computed]
    public function staff()
    {
        return User::orderBy('firstName')->get();
    }

    public function save(): void
    {
        $this->validate([
            'jobOrderId'   => 'required|exists:job_orders,id',
            'type'         => 'required|in:pickup,delivery',
            'scheduledAt'  => 'required|date',
            'recipientName'=> 'nullable|string|max:255',
        ]);

        $job = JobOrder::findOrFail($this->jobOrderId);

        $delivery = Delivery::create([
            'job_order_id'         => $job->id,
            'client_id'            => $job->client_id,
            'dispatch_officer_id'  => $this->dispatchOfficerId ?: null,
            'type'                 => $this->type,
            'status'               => 'scheduled',
            'recipient_name'       => $this->recipientName ?: null,
            'recipient_phone'      => $this->recipientPhone ?: null,
            'address'              => $this->address ?: null,
            'scheduled_at'         => $this->scheduledAt,
            'notes'                => $this->notes ?: null,
        ]);

        Activity::log($delivery, 'created', 'Delivery scheduled for job ' . $job->job_number);

        session()->flash('success', 'Delivery scheduled.');
        $this->redirect(route('ops.dispatch.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.dispatch.delivery-form')
            ->title('Schedule Delivery');
    }
}
