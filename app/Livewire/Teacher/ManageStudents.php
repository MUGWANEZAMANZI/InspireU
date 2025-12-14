<?php

namespace App\Livewire\Teacher;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ManageStudents extends Component
{
    use WithPagination;

    public $courseId;
    public $course;
    public $search = '';
    public $statusFilter = '';

    public function mount($courseId = null)
    {
        $this->courseId = $courseId;
        if ($courseId) {
            $this->course = Course::where('teacher_id', Auth::id())->findOrFail($courseId);
        }
    }

    public function approveEnrollment($enrollmentId)
    {
        $enrollment = Enrollment::findOrFail($enrollmentId);
        $enrollment->update([
            'status' => 'active',
            'enrolled_at' => now(),
        ]);
        session()->flash('message', 'Student enrollment approved.');
    }

    public function rejectEnrollment($enrollmentId)
    {
        $enrollment = Enrollment::findOrFail($enrollmentId);
        $enrollment->update(['status' => 'cancelled']);
        session()->flash('message', 'Student enrollment rejected.');
    }

    public function render()
    {
        $enrollments = Enrollment::with(['student', 'course'])
            ->when($this->courseId, function ($q) {
                $q->where('course_id', $this->courseId);
            })
            ->when(!$this->courseId, function ($q) {
                $teacherCourseIds = Course::where('teacher_id', Auth::id())->pluck('id');
                $q->whereIn('course_id', $teacherCourseIds);
            })
            ->when($this->search, function ($q) {
                $q->whereHas('student', function ($sq) {
                    $sq->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($q) {
                $q->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(15);

        $courses = Course::where('teacher_id', Auth::id())->get();

        return view('livewire.teacher.manage-students', compact('enrollments', 'courses'));
    }
}
