<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Certificate extends Component
{
    public $course;
    public $enrollment;

    public function mount($courseId)
    {
        $this->course = Course::with('teacher')->findOrFail($courseId);
        
        $this->enrollment = Enrollment::where('course_id', $courseId)
            ->where('student_id', Auth::id())
            ->where('status', 'completed')
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.student.certificate');
    }
}
