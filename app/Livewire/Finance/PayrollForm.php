<?php

namespace App\Livewire\Finance;

use App\Models\Payroll;
use App\Models\User;
use App\Support\Activity;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.ops')]
class PayrollForm extends Component
{
    public int $userId = 0;
    public string $periodStart = '';
    public string $periodEnd = '';
    public string $gross = '';
    public string $deductions = '0';
    public string $notes = '';

    public function mount(): void
    {
        $this->periodStart = now()->startOfMonth()->format('Y-m-d');
        $this->periodEnd   = now()->endOfMonth()->format('Y-m-d');
    }

    #[Computed]
    public function staff()
    {
        return User::orderBy('firstName')->get();
    }

    public function save(): void
    {
        $this->validate([
            'userId'      => 'required|exists:users,id',
            'periodStart' => 'required|date',
            'periodEnd'   => 'required|date|after_or_equal:periodStart',
            'gross'       => 'required|numeric|min:0.01',
            'deductions'  => 'nullable|numeric|min:0',
        ]);

        $grossKobo      = (int) round(((float) $this->gross) * 100);
        $deductionsKobo = (int) round(((float) ($this->deductions ?: 0)) * 100);

        $payroll = Payroll::create([
            'user_id'         => $this->userId,
            'created_by'      => auth()->id(),
            'period_start'    => $this->periodStart,
            'period_end'      => $this->periodEnd,
            'gross_kobo'      => $grossKobo,
            'deductions_kobo' => $deductionsKobo,
            'net_kobo'        => $grossKobo - $deductionsKobo,
            'notes'           => $this->notes ?: null,
        ]);

        Activity::log($payroll, 'created', 'Payroll run created for ' . $payroll->user->firstName . ' ' . $payroll->user->lastName);

        session()->flash('success', 'Payroll entry created.');
        $this->redirect(route('ops.payroll.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.finance.payroll-form')
            ->title('New Payroll Entry');
    }
}
