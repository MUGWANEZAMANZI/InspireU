<?php

namespace App\Livewire\Student;

use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class MyCourses extends Component
{
    use WithPagination;

    public $statusFilter = '';

    public function render()
    {
        $enrollments = Enrollment::with(['course.teacher', 'course.category'])
            ->where('student_id', Auth::id())
            ->when($this->statusFilter, function ($q) {
                $q->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(9);

        return view('livewire.student.my-courses', compact('enrollments'));
    }
}
