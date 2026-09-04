<?php

namespace App\Livewire\Orm;

use App\Models\Quotation;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.ops')]
class QuotationDetail extends Component
{
    public int $quotationId;

    public function mount(int $quotationId): void
    {
        $this->quotationId = $quotationId;
    }

    public function getQuotationProperty()
    {
        return Quotation::with(['client', 'items', 'jobOrder', 'createdBy'])->findOrFail($this->quotationId);
    }

    public function render()
    {
        return view('livewire.orm.quotation-detail')
            ->title('Quotation ' . $this->quotation->ref_number);
    }
}
