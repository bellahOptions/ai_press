<?php

namespace App\Livewire\Erm;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

#[Layout('layouts.ops')]
class PurchaseOrderList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }

    #[Computed]
    public function purchaseOrders()
    {
        return PurchaseOrder::query()
            ->with(['supplier', 'createdBy'])
            ->when($this->search, fn ($q) =>
                $q->where('ref_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('supplier', fn ($s) => $s->where('name', 'like', '%' . $this->search . '%'))
            )
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->latest()
            ->paginate(15);
    }

    #[Computed]
    public function statusCounts(): array
    {
        return PurchaseOrder::query()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function render()
    {
        return view('livewire.erm.purchase-order-list')
            ->title('Purchase Orders');
    }
}
