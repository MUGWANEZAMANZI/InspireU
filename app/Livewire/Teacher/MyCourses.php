<?php

namespace App\Livewire\Teacher;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class MyCourses extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $statusFilter = '';
    public $showModal = false;
    public $courseId;
    public $title = '';
    public $category_id = '';
    public $description = '';
    public $objectives = '';
    public $level = 'beginner';
    public $price = 0;
    public $is_free = true;
    public $duration_hours = '';
    public $max_students = '';
    public $start_date = '';
    public $end_date = '';
    public $thumbnail;

    protected $rules = [
        'title' => 'required|min:5',
        'category_id' => 'required|exists:categories,id',
        'description' => 'required|min:20',
        'objectives' => 'nullable|string',
        'level' => 'required|in:beginner,intermediate,advanced',
        'price' => 'required|numeric|min:0',
        'is_free' => 'boolean',
        'duration_hours' => 'nullable|integer',
        'max_students' => 'nullable|integer',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
    ];

    public function updatingSearch()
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
        $this->courseId = null;
        $this->title = '';
        $this->category_id = '';
        $this->description = '';
        $this->objectives = '';
        $this->level = 'beginner';
        $this->price = 0;
        $this->is_free = true;
        $this->duration_hours = '';
        $this->max_students = '';
        $this->start_date = '';
        $this->end_date = '';
        $this->thumbnail = null;
    }

    public function edit($id)
    {
        $course = Course::where('teacher_id', Auth::id())->findOrFail($id);
        $this->courseId = $course->id;
        $this->title = $course->title;
        $this->category_id = $course->category_id;
        $this->description = $course->description;
        $this->objectives = $course->objectives;
        $this->level = $course->level;
        $this->price = $course->price;
        $this->is_free = $course->is_free;
        $this->duration_hours = $course->duration_hours;
        $this->max_students = $course->max_students;
        $this->start_date = $course->start_date?->format('Y-m-d') ?? '';
        $this->end_date = $course->end_date?->format('Y-m-d') ?? '';
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'teacher_id' => Auth::id(),
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'category_id' => $this->category_id,
            'description' => $this->description,
            'objectives' => $this->objectives,
            'level' => $this->level,
            'price' => $this->price,
            'is_free' => $this->is_free,
            'duration_hours' => $this->duration_hours,
            'max_students' => $this->max_students,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ];

        if ($this->courseId) {
            $course = Course::where('teacher_id', Auth::id())->findOrFail($this->courseId);
            $course->update($data);
            session()->flash('message', 'Course updated successfully.');
        } else {
            Course::create($data);
            session()->flash('message', 'Course created successfully.');
        }

        $this->closeModal();
    }

    public function publish($id)
    {
        $course = Course::where('teacher_id', Auth::id())->findOrFail($id);
        $course->update(['status' => 'published']);
        session()->flash('message', 'Course published successfully.');
    }

    public function unpublish($id)
    {
        $course = Course::where('teacher_id', Auth::id())->findOrFail($id);
        $course->update(['status' => 'draft']);
        session()->flash('message', 'Course unpublished.');
    }

    public function render()
    {
        $courses = Course::where('teacher_id', Auth::id())
            ->with(['category', 'enrollments'])
            ->when($this->search, function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter, function ($q) {
                $q->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        $categories = Category::where('is_active', true)->get();

        return view('livewire.teacher.my-courses', compact('courses', 'categories'));
    }
}
