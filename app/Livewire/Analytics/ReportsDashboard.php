<?php

namespace App\Livewire\Analytics;

use App\Models\Client;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\JobOrder;
use App\Models\Payment;
use App\Models\Material;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

#[Layout('layouts.ops')]
class ReportsDashboard extends Component
{
    public string $period = 'month';
    public string $tab    = 'revenue';

    public function updatedPeriod(): void
    {
        unset($this->revenueRows, $this->expenseRows, $this->jobsRows, $this->invoiceRows);
    }

    private function start(): \Carbon\Carbon
    {
        return match ($this->period) {
            'week'    => now()->startOfWeek(),
            'year'    => now()->startOfYear(),
            'quarter' => now()->startOfQuarter(),
            default   => now()->startOfMonth(),
        };
    }

    #[Computed]
    public function kpis(): array
    {
        $start = $this->start();
        $totalRev  = Payment::whereBetween('paid_at', [$start, now()])->sum('amount_kobo');
        $totalExp  = Expense::whereBetween('expense_date', [$start, now()])->sum('amount_kobo');
        $openJobs  = JobOrder::whereNotIn('status', ['closed', 'cancelled'])->count();
        $overdueInv = Invoice::where('due_date', '<', today())
            ->whereNotIn('status', ['paid', 'cancelled'])->count();

        return [
            'revenue'      => $totalRev,
            'expenses'     => $totalExp,
            'profit'       => $totalRev - $totalExp,
            'open_jobs'    => $openJobs,
            'overdue_inv'  => $overdueInv,
            'low_stock'    => Material::whereColumn('current_stock', '<=', 'reorder_threshold')->where('active', true)->count(),
        ];
    }

    #[Computed]
    public function revenueRows()
    {
        $start = $this->start();
        $fmt   = $this->period === 'year' ? '%b %Y' : '%d %b';

        return Payment::selectRaw("DATE_FORMAT(paid_at, '{$fmt}') as label, SUM(amount_kobo)/100 as total, COUNT(*) as txns, MIN(paid_at) as first_paid_at")
            ->whereBetween('paid_at', [$start, now()])
            ->groupByRaw("label, DATE_FORMAT(paid_at, '{$fmt}')")
            ->orderBy('first_paid_at')
            ->get();
    }

    #[Computed]
    public function jobsRows()
    {
        $start = $this->start();
        return JobOrder::with('client')
            ->whereBetween('created_at', [$start, now()])
            ->select('job_number', 'client_id', 'status', 'job_type', 'due_date', 'created_at')
            ->latest()
            ->limit(50)
            ->get();
    }

    #[Computed]
    public function invoiceRows()
    {
        $start = $this->start();
        return Invoice::with('client')
            ->whereBetween('created_at', [$start, now()])
            ->select('invoice_number', 'client_id', 'status', 'total_kobo', 'due_date', 'created_at')
            ->latest()
            ->limit(50)
            ->get();
    }

    #[Computed]
    public function expenseRows()
    {
        $start = $this->start();
        return Expense::whereBetween('expense_date', [$start, now()])
            ->select('description', 'category', 'amount_kobo', 'expense_date', 'reference')
            ->latest('expense_date')
            ->limit(50)
            ->get();
    }

    #[Computed]
    public function topClients()
    {
        $start = $this->start();
        return Client::withSum(['invoices as paid_kobo' => fn ($q) =>
                $q->where('status', 'paid')->whereBetween('created_at', [$start, now()])
            ], 'total_kobo')
            ->having('paid_kobo', '>', 0)
            ->orderByDesc('paid_kobo')
            ->limit(10)
            ->get(['id', 'name', 'company']);
    }

    public function render()
    {
        return view('livewire.analytics.reports-dashboard')
            ->title('Reports');
    }
}
