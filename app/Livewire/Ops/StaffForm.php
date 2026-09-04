<?php

namespace App\Livewire\Ops;

use App\Models\StaffProfile;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('layouts.ops')]
class StaffForm extends Component
{
    public ?int $userId = null;

    public string $firstName = '';
    public string $lastName = '';
    public string $email = '';
    public string $phone = '';
    public string $password = '';
    public string $role = '';
    public string $status = 'active';
    public string $department = '';
    public string $employeeId = '';

    public function mount(?int $userId = null): void
    {
        $this->userId = $userId;

        if ($this->userId) {
            $user = User::with(['roles', 'staffProfile'])->findOrFail($this->userId);
            $this->firstName  = $user->firstName;
            $this->lastName   = $user->lastName;
            $this->email      = $user->email;
            $this->phone      = (string) $user->phone;
            $this->status     = $user->status ?? 'active';
            $this->role       = $user->roles->first()?->name ?? '';
            $this->department = (string) $user->staffProfile?->department;
            $this->employeeId = (string) $user->staffProfile?->employee_id;
        }
    }

    #[Computed]
    public function roles()
    {
        return Role::orderBy('name')->pluck('name', 'name');
    }

    public function save(): void
    {
        $this->validate([
            'firstName' => 'required|string|max:255',
            'lastName'  => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:users,email,' . ($this->userId ?? 'NULL') . ',id',
            'phone'     => 'nullable|string|max:50',
            'role'      => 'nullable|string',
            'status'    => 'required|in:active,inactive',
            'password'  => $this->userId ? 'nullable|min:8' : 'required|min:8',
        ]);

        $data = [
            'firstName' => $this->firstName,
            'lastName'  => $this->lastName,
            'email'     => $this->email,
            'phone'     => $this->phone ?: null,
            'status'    => $this->status,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->userId) {
            $user = User::findOrFail($this->userId);
            $user->update($data);
            Activity::log($user, 'updated', 'Staff profile updated: ' . $user->firstName . ' ' . $user->lastName);
            session()->flash('success', 'Staff member updated.');
        } else {
            $data['email_verified_at'] = now();
            $user = User::create($data);
            Activity::log($user, 'created', 'Staff member added: ' . $user->firstName . ' ' . $user->lastName);
            session()->flash('success', 'Staff member added.');
        }

        if ($this->role) {
            $user->syncRoles([$this->role]);
        } else {
            $user->syncRoles([]);
        }

        if ($this->department || $this->employeeId) {
            StaffProfile::updateOrCreate(
                ['user_id' => $user->id],
                ['department' => $this->department ?: null, 'employee_id' => $this->employeeId ?: null]
            );
        }

        $this->redirect(route('ops.staff.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.ops.staff-form')
            ->title($this->userId ? 'Edit Staff' : 'Add Staff');
    }
}
