<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class Landing extends Component
{
    use WithPagination;

    public $filterCategory = '';
    public $searchTerm = '';
    public $levelFilter = '';
    public $priceFilter = '';

    public function updatingFilterCategory() { $this->resetPage(); }
    public function updatingSearchTerm() { $this->resetPage(); }
    public function updatingLevelFilter() { $this->resetPage(); }
    public function updatingPriceFilter() { $this->resetPage(); }

    public function render()
    {
        $courses = Course::with(['teacher', 'category', 'enrollments', 'reviews'])
            ->where('status', 'published')
            ->when($this->filterCategory, fn($q) => $q->where('category_id', $this->filterCategory))
            ->when($this->levelFilter, fn($q) => $q->where('level', $this->levelFilter))
            ->when($this->priceFilter === 'free', fn($q) => $q->where('is_free', true))
            ->when($this->priceFilter === 'paid', fn($q) => $q->where('is_free', false))
            ->when($this->searchTerm, fn($q) => $q->where(function($sq) {
                $sq->where('title', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $this->searchTerm . '%')
                    ->orWhereHas('teacher', function($tq) {
                        $tq->where('name', 'like', '%' . $this->searchTerm . '%');
                    });
            }))
            ->latest()
            ->paginate(9);

        $categories = Category::where('is_active', true)
            ->withCount('courses')
            ->get();

        return view('livewire.landing', compact('courses', 'categories'));
    }
}

