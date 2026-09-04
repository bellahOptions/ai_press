<?php

namespace App\Livewire\Erm;

use App\Models\Supplier;
use App\Support\Activity;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.ops')]
class SupplierForm extends Component
{
    public ?int $supplierId = null;

    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $contactPerson = '';
    public string $notes = '';
    public bool $active = true;

    public function mount(?int $supplierId = null): void
    {
        $this->supplierId = $supplierId;

        if ($this->supplierId) {
            $supplier = Supplier::findOrFail($this->supplierId);
            $this->name          = $supplier->name;
            $this->email         = (string) $supplier->email;
            $this->phone         = (string) $supplier->phone;
            $this->address       = (string) $supplier->address;
            $this->contactPerson = (string) $supplier->contact_person;
            $this->notes         = (string) $supplier->notes;
            $this->active        = $supplier->active;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name'  => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $data = [
            'name'           => $this->name,
            'email'          => $this->email ?: null,
            'phone'          => $this->phone ?: null,
            'address'        => $this->address ?: null,
            'contact_person' => $this->contactPerson ?: null,
            'notes'          => $this->notes ?: null,
            'active'         => $this->active,
        ];

        if ($this->supplierId) {
            $supplier = Supplier::findOrFail($this->supplierId);
            $supplier->update($data);
            Activity::log($supplier, 'updated', 'Supplier updated: ' . $supplier->name);
            session()->flash('success', 'Supplier updated.');
        } else {
            $supplier = Supplier::create($data);
            Activity::log($supplier, 'created', 'Supplier added: ' . $supplier->name);
            session()->flash('success', 'Supplier added.');
        }

        $this->redirect(route('ops.suppliers.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.erm.supplier-form')
            ->title($this->supplierId ? 'Edit Supplier' : 'New Supplier');
    }
}
