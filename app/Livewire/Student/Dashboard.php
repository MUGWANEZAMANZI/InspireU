<?php

namespace App\Livewire\Student;

use App\Models\Enrollment;
use App\Models\LessonProgress;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $student = Auth::user();
        
        $enrollments = Enrollment::with(['course.modules.lessons'])
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->get();

        $stats = [
            'enrolled_courses' => $enrollments->count(),
            'completed_courses' => Enrollment::where('student_id', $student->id)
                ->where('status', 'completed')
                ->count(),
            'in_progress' => $enrollments->where('progress_percentage', '>', 0)
                ->where('progress_percentage', '<', 100)
                ->count(),
            'certificates' => Enrollment::where('student_id', $student->id)
                ->where('status', 'completed')
                ->count(),
        ];

        $continue_learning = $enrollments->sortByDesc('updated_at')->take(3);

        return view('livewire.student.dashboard', compact('stats', 'continue_learning'));
    }
}
