<?php

namespace App\Livewire\Ops;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Spatie\Permission\Models\Role;

#[Layout('layouts.ops')]
class StaffList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $role   = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingRole(): void { $this->resetPage(); }

    #[Computed]
    public function staff()
    {
        return User::with('roles')
            ->when($this->search, fn ($q) =>
                $q->where(function ($inner) {
                    $inner->where('firstName', 'like', '%' . $this->search . '%')
                          ->orWhere('lastName',  'like', '%' . $this->search . '%')
                          ->orWhere('email',     'like', '%' . $this->search . '%');
                })
            )
            ->when($this->role, fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('name', $this->role)))
            ->orderBy('firstName')
            ->paginate(20);
    }

    #[Computed]
    public function roles()
    {
        return Role::orderBy('name')->pluck('name', 'name');
    }

    public function render()
    {
        return view('livewire.ops.staff-list')
            ->title('Staff Management');
    }
}
