<?php

namespace App\Livewire\Admin;

use App\Models\TeacherRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ManageTeacherRequests extends Component
{
    use WithPagination;

    public $statusFilter = '';
    public $selectedRequest;
    public $showModal = false;
    public $adminNotes = '';

    public function viewRequest($requestId)
    {
        $this->selectedRequest = TeacherRequest::with('user')->findOrFail($requestId);
        $this->adminNotes = $this->selectedRequest->admin_notes ?? '';
        $this->showModal = true;
    }

    public function approveRequest()
    {
        if (!$this->selectedRequest) return;

        // Update request status
        $this->selectedRequest->update([
            'status' => 'approved',
            'admin_notes' => $this->adminNotes,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // Update user role to teacher
        $user = $this->selectedRequest->user;
        $user->update([
            'role' => 'teacher',
            'bio' => $this->selectedRequest->bio,
        ]);

        session()->flash('message', 'Teacher request approved! User is now a teacher.');
        $this->closeModal();
    }

    public function rejectRequest()
    {
        if (!$this->selectedRequest) return;

        $this->selectedRequest->update([
            'status' => 'rejected',
            'admin_notes' => $this->adminNotes,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        session()->flash('message', 'Teacher request rejected.');
        $this->closeModal();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedRequest = null;
        $this->adminNotes = '';
    }

    public function render()
    {
        $requests = TeacherRequest::with('user')
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.manage-teacher-requests', compact('requests'));
    }
}
