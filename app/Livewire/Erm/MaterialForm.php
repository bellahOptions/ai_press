<?php

namespace App\Livewire\Erm;

use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\Supplier;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

#[Layout('layouts.ops')]
class MaterialForm extends Component
{
    public ?int $materialId = null;

    public int|string $category_id      = '';
    public int|string $supplier_id      = '';
    public string     $name             = '';
    public string     $sku              = '';
    public string     $unit             = 'pcs';
    public string     $unit_cost_naira  = '';
    public string     $current_stock    = '';
    public string     $reorder_threshold = '';
    public string     $description      = '';
    public bool       $active           = true;

    public function mount(?int $materialId = null): void
    {
        $this->materialId = $materialId;

        if ($materialId) {
            $m = Material::findOrFail($materialId);
            $this->category_id        = $m->category_id ?? '';
            $this->supplier_id        = $m->supplier_id ?? '';
            $this->name               = $m->name;
            $this->sku                = $m->sku ?? '';
            $this->unit               = $m->unit ?? 'pcs';
            $this->unit_cost_naira    = $m->unit_cost_kobo ? number_format($m->unit_cost_kobo / 100, 2, '.', '') : '';
            $this->current_stock      = (string) $m->current_stock;
            $this->reorder_threshold  = (string) $m->reorder_threshold;
            $this->description        = $m->description ?? '';
            $this->active             = $m->active;
        }
    }

    #[Computed]
    public function categories()
    {
        return MaterialCategory::orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function suppliers()
    {
        return Supplier::where('active', true)->orderBy('name')->get(['id', 'name']);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'category_id'       => 'nullable|exists:material_categories,id',
            'supplier_id'       => 'nullable|exists:suppliers,id',
            'name'              => 'required|string|max:255',
            'sku'               => 'nullable|string|max:100',
            'unit'              => 'required|string|max:50',
            'unit_cost_naira'   => 'nullable|numeric|min:0',
            'current_stock'     => 'required|numeric|min:0',
            'reorder_threshold' => 'required|numeric|min:0',
            'description'       => 'nullable|string',
            'active'            => 'boolean',
        ]);

        $data = array_merge($validated, [
            'unit_cost_kobo'   => (int) round(($validated['unit_cost_naira'] ?? 0) * 100),
            'category_id'      => $validated['category_id'] ?: null,
            'supplier_id'      => $validated['supplier_id'] ?: null,
        ]);
        unset($data['unit_cost_naira']);

        if ($this->materialId) {
            Material::findOrFail($this->materialId)->update($data);
            session()->flash('success', 'Material updated.');
        } else {
            Material::create($data);
            session()->flash('success', 'Material added to inventory.');
        }

        $this->redirect(route('ops.inventory.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.erm.material-form')
            ->title($this->materialId ? 'Edit Material' : 'Add Material');
    }
}
