<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class UserManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';

    public $selectedUsers = [];

    public $selectAll = false;

    public $isEdit = false;

    public $user_id;

    public $name;

    public $email;

    public $password;

    public $role;

    public $roles = [];

    public function mount(): void
    {
        $this->roles = Role::query()->orderBy('name')->pluck('name')->toArray();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
        $this->selectAll = false;
        $this->selectedUsers = [];
    }

    protected function usersQuery()
    {
        return User::query()
            ->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->latest();
    }

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedUsers = $this->usersQuery()
                ->paginate(10)
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedUsers = [];
        }
    }

    protected function rules(): array
    {
        $emailRule = Rule::unique('users', 'email');
        if ($this->user_id) {
            $emailRule = $emailRule->ignore($this->user_id);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', $emailRule],
            'password' => [$this->isEdit ? 'nullable' : 'required', 'string', 'min:6'],
            'role' => ['required', 'string', Rule::in($this->roles)],
        ];
    }

    public function openCreate(): void
    {

        $this->resetForm();
        $this->isEdit = false;
        $this->dispatch('show-user-modal');
    }

    public function edit($id): void
    {
        $user = User::findOrFail($id);
        $this->authorize('update', $user);

        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = null;
        $this->role = $user->getRoleNames()->first();

        $this->isEdit = true;
        $this->dispatch('show-user-modal');
    }

    public function save(): void
    {
        $this->authorize(...$this->user_id ? ['update', User::findOrFail($this->user_id)] : ['create', User::class]);

        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if (! empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $user = User::updateOrCreate(['id' => $this->user_id], $data);

        $user->syncRoles([$this->role]);

        $this->dispatch('hide-user-modal');
        $this->resetForm();

        session()->flash('message', $this->isEdit ? __('messages.user.updated') : __('messages.user.created'));
    }

    public function deleteSelected(): void
    {

        if (! empty($this->selectedUsers)) {
            $users = User::whereIn('id', $this->selectedUsers)->get();
            $users->each(fn (User $user) => $this->authorize('delete', $user));
            User::whereKey($users->modelKeys())->delete();

            $this->selectedUsers = [];
            $this->selectAll = false;
            $this->resetPage();

            session()->flash('message', __('messages.user.bulk_deleted'));
        }
    }

    public function delete($id): void
    {

        $user = User::find($id);
        if ($user) {
            $this->authorize('delete', $user);
            $user->delete();
            session()->flash('message', __('messages.user.deleted'));
        }

        $this->resetPage();
    }

    public function resetForm(): void
    {
        $this->reset(['isEdit', 'user_id', 'name', 'email', 'password', 'role']);
    }

    public function render()
    {
        $users = $this->usersQuery()->paginate(10);

        return view('livewire.users.user-manager', compact('users'));
    }
}
