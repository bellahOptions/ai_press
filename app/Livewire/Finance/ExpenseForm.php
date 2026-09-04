<?php

namespace App\Livewire\Finance;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\JobOrder;
use App\Support\Activity;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.ops')]
class ExpenseForm extends Component
{
    public ?int $expenseId = null;

    public int $categoryId = 0;
    public ?int $jobOrderId = null;
    public string $description = '';
    public string $amount = '';
    public string $vendor = '';
    public string $expenseDate = '';
    public string $notes = '';

    public function mount(?int $expenseId = null): void
    {
        $this->expenseId = $expenseId;

        if ($this->expenseId) {
            $expense = Expense::findOrFail($this->expenseId);
            $this->categoryId   = $expense->category_id;
            $this->jobOrderId   = $expense->job_order_id;
            $this->description  = $expense->description;
            $this->amount       = number_format($expense->amount_kobo / 100, 2, '.', '');
            $this->vendor       = (string) $expense->vendor;
            $this->expenseDate  = optional($expense->expense_date)->format('Y-m-d');
            $this->notes        = (string) $expense->notes;
        } else {
            $this->expenseDate = now()->format('Y-m-d');
        }
    }

    #[Computed]
    public function categories()
    {
        return ExpenseCategory::orderBy('name')->get();
    }

    #[Computed]
    public function jobOrders()
    {
        return JobOrder::whereNotIn('status', ['closed', 'cancelled'])->latest()->limit(50)->get();
    }

    public function save(): void
    {
        $this->validate([
            'categoryId'  => 'required|exists:expense_categories,id',
            'jobOrderId'  => 'nullable|exists:job_orders,id',
            'description' => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0.01',
            'vendor'      => 'nullable|string|max:255',
            'expenseDate' => 'required|date',
            'notes'       => 'nullable|string',
        ]);

        $data = [
            'category_id'   => $this->categoryId,
            'job_order_id'  => $this->jobOrderId ?: null,
            'description'   => $this->description,
            'amount_kobo'   => (int) round(((float) $this->amount) * 100),
            'vendor'        => $this->vendor ?: null,
            'expense_date'  => $this->expenseDate,
            'notes'         => $this->notes ?: null,
        ];

        if ($this->expenseId) {
            $expense = Expense::findOrFail($this->expenseId);
            $expense->update($data);
            Activity::log($expense, 'updated', 'Expense updated: ' . $expense->description);
            session()->flash('success', 'Expense updated.');
        } else {
            $data['recorded_by'] = auth()->id();
            $expense = Expense::create($data);
            Activity::log($expense, 'created', 'Expense recorded: ' . $expense->description);
            session()->flash('success', 'Expense recorded.');
        }

        $this->redirect(route('ops.expenses.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.finance.expense-form')
            ->title($this->expenseId ? 'Edit Expense' : 'New Expense');
    }
}
