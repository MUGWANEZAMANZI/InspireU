<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseDetails extends Component
{
    public $courseId;
    public $course;
    public $isEnrolled = false;
    public $enrollment;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
        $this->course = Course::with(['teacher', 'category', 'modules.lessons', 'reviews.student', 'enrollments'])
            ->findOrFail($courseId);

        if (Auth::check()) {
            $this->enrollment = Enrollment::where('course_id', $courseId)
                ->where('student_id', Auth::id())
                ->first();
            $this->isEnrolled = $this->enrollment !== null;
        }
    }

    public function enroll()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check again if already enrolled (in case state is stale)
        $existingEnrollment = Enrollment::where('course_id', $this->courseId)
            ->where('student_id', Auth::id())
            ->first();

        if ($existingEnrollment) {
            session()->flash('error', 'You are already enrolled in this course.');
            $this->isEnrolled = true;
            $this->enrollment = $existingEnrollment;
            
            // Redirect to course viewer if free course
            if ($this->course->is_free) {
                return redirect()->route('student.course.viewer', $this->courseId);
            }
            return;
        }

        // Check if course is full
        if ($this->course->max_students && $this->course->total_students >= $this->course->max_students) {
            session()->flash('error', 'This course is full.');
            return;
        }

        $enrollment = Enrollment::create([
            'student_id' => Auth::id(),
            'course_id' => $this->courseId,
            'status' => $this->course->is_free ? 'active' : 'pending',
            'price_paid' => $this->course->price,
            'enrolled_at' => $this->course->is_free ? now() : null,
        ]);

        if (!$this->course->is_free) {
            // Create payment record
            Payment::create([
                'student_id' => Auth::id(),
                'course_id' => $this->courseId,
                'enrollment_id' => $enrollment->id,
                'amount' => $this->course->price,
                'status' => 'pending',
            ]);

            session()->flash('message', 'Please complete the payment to access the course.');
            return redirect()->route('student.payment', ['enrollmentId' => $enrollment->id]);
        }

        session()->flash('message', 'Successfully enrolled in the course!');
        $this->isEnrolled = true;
        $this->enrollment = $enrollment;
        
        // Redirect to course viewer
        return redirect()->route('student.course.viewer', $this->courseId);
    }

    public function render()
    {
        return view('livewire.course-details');
    }
}
