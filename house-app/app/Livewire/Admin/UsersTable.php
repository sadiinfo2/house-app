<?php

namespace App\Livewire\Admin;

use Database\Seeders\RolePermissionSeeder;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Auth\Models\User;

class UsersTable extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updateRole(int $userId, string $role): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);
        abort_unless(in_array($role, RolePermissionSeeder::ROLES, true), 422);

        $user = User::findOrFail($userId);
        $user->syncRoles([$role]);

        session()->flash('status', "{$user->name} এর রোল পরিবর্তন হয়েছে।");
    }

    #[Computed]
    public function roles(): array
    {
        return RolePermissionSeeder::ROLES;
    }

    public function render(): View
    {
        $users = User::query()
            ->with('roles')
            ->when($this->search, fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.users-table', ['users' => $users]);
    }
}
