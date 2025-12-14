<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseViewer extends Component
{
    public $courseId;
    public $course;
    public $enrollment;
    public $selectedLesson;
    public $currentModule;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
        $this->course = Course::with(['modules.lessons', 'teacher'])
            ->findOrFail($courseId);

        $this->enrollment = Enrollment::where('course_id', $courseId)
            ->where('student_id', Auth::id())
            ->firstOrFail();

        // Load first lesson if no lesson selected
        if (!$this->selectedLesson) {
            $firstModule = $this->course->modules->first();
            if ($firstModule) {
                $this->selectedLesson = $firstModule->lessons->first();
                $this->currentModule = $firstModule;
            }
        }
    }

    public function selectLesson($lessonId)
    {
        $this->selectedLesson = Lesson::with('module')->findOrFail($lessonId);
        $this->currentModule = $this->selectedLesson->module;
    }

    public function markAsComplete($lessonId)
    {
        LessonProgress::updateOrCreate(
            [
                'student_id' => Auth::id(),
                'lesson_id' => $lessonId,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        $this->updateCourseProgress();
        session()->flash('message', 'Lesson marked as complete!');
    }

    private function updateCourseProgress()
    {
        $totalLessons = 0;
        $completedLessons = 0;

        foreach ($this->course->modules as $module) {
            $totalLessons += $module->lessons->count();
            foreach ($module->lessons as $lesson) {
                if ($lesson->isCompletedBy(Auth::id())) {
                    $completedLessons++;
                }
            }
        }

        $progress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

        $this->enrollment->update([
            'progress_percentage' => $progress,
            'status' => $progress >= 100 ? 'completed' : 'active',
            'completed_at' => $progress >= 100 ? now() : null,
        ]);

        // Dispatch event when course is completed
        if ($progress >= 100) {
            $this->dispatch('course-completed');
        }
    }

    public function downloadCertificate()
    {
        if ($this->enrollment->status !== 'completed') {
            session()->flash('error', 'You must complete the course first.');
            return;
        }

        return redirect()->route('student.certificate', $this->course->id);
    }

    public function render()
    {
        return view('livewire.student.course-viewer');
    }
}
