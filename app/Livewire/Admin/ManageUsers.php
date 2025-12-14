<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class ManageUsers extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = '';
    public $showModal = false;
    public $userId;
    public $name = '';
    public $email = '';
    public $role = 'student';
    public $phone = '';
    public $bio = '';
    public $is_active = true;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email|unique:users,email',
        'role' => 'required|in:admin,teacher,student',
        'phone' => 'nullable|string',
        'bio' => 'nullable|string',
        'is_active' => 'boolean',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleFilter()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->userId = null;
        $this->name = '';
        $this->email = '';
        $this->role = 'student';
        $this->phone = '';
        $this->bio = '';
        $this->is_active = true;
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->phone = $user->phone;
        $this->bio = $user->bio;
        $this->is_active = $user->is_active;
        $this->showModal = true;
    }

    public function save()
    {
        if ($this->userId) {
            $this->validate([
                'name' => 'required|min:3',
                'email' => 'required|email|unique:users,email,' . $this->userId,
                'role' => 'required|in:admin,teacher,student',
                'phone' => 'nullable|string',
                'bio' => 'nullable|string',
                'is_active' => 'boolean',
            ]);

            $user = User::findOrFail($this->userId);
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'phone' => $this->phone,
                'bio' => $this->bio,
                'is_active' => $this->is_active,
            ]);

            session()->flash('message', 'User updated successfully.');
        } else {
            $this->validate();

            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'phone' => $this->phone,
                'bio' => $this->bio,
                'is_active' => $this->is_active,
                'password' => bcrypt('password123'),
            ]);

            session()->flash('message', 'User created successfully.');
        }

        $this->closeModal();
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);
        session()->flash('message', 'User status updated.');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->when($this->roleFilter, function ($q) {
                $q->where('role', $this->roleFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.manage-users', compact('users'));
    }
}
