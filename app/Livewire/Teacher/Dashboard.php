<?php

namespace App\Livewire\Teacher;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $teacher = Auth::user();
        
        $stats = [
            'total_courses' => $teacher->taughtCourses()->count(),
            'published_courses' => $teacher->taughtCourses()->where('status', 'published')->count(),
            'total_students' => Enrollment::whereIn('course_id', $teacher->taughtCourses()->pluck('id'))
                ->where('status', 'active')
                ->distinct('student_id')
                ->count(),
            'total_revenue' => $teacher->taughtCourses()
                ->with('payments')
                ->get()
                ->flatMap->payments
                ->where('status', 'completed')
                ->sum('amount'),
        ];

        $my_courses = $teacher->taughtCourses()
            ->withCount(['enrollments', 'reviews'])
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        $recent_enrollments = Enrollment::with(['student', 'course'])
            ->whereIn('course_id', $teacher->taughtCourses()->pluck('id'))
            ->latest()
            ->take(10)
            ->get();

        return view('livewire.teacher.dashboard', compact('stats', 'my_courses', 'recent_enrollments'));
    }
}
