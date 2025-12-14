<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\Category;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class ManageCourses extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $categoryFilter = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function toggleStatus($id)
    {
        $course = Course::findOrFail($id);
        
        if ($course->status === 'published') {
            $course->update(['status' => 'draft']);
        } else {
            $course->update(['status' => 'published']);
        }

        session()->flash('message', 'Course status updated.');
    }

    public function deleteCourse($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        session()->flash('message', 'Course deleted successfully.');
    }

    public function render()
    {
        $courses = Course::with(['teacher', 'category', 'enrollments'])
            ->when($this->search, function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter, function ($q) {
                $q->where('status', $this->statusFilter);
            })
            ->when($this->categoryFilter, function ($q) {
                $q->where('category_id', $this->categoryFilter);
            })
            ->latest()
            ->paginate(10);

        $categories = Category::where('is_active', true)->get();

        return view('livewire.admin.manage-courses', compact('courses', 'categories'));
    }
}
