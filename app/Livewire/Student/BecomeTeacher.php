<?php

namespace App\Livewire\Student;

use App\Models\TeacherRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BecomeTeacher extends Component
{
    public $bio;
    public $expertise;
    public $experience;
    public $linkedin;
    public $portfolio;
    public $existingRequest;

    public function mount()
    {
        // Check if user already has a pending or approved request
        $this->existingRequest = TeacherRequest::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->first();
    }

    public function submitRequest()
    {
        $this->validate([
            'bio' => 'required|min:50|max:1000',
            'expertise' => 'required|min:10',
            'experience' => 'nullable|max:2000',
            'linkedin' => 'nullable|url',
            'portfolio' => 'nullable|url',
        ], [
            'bio.required' => 'Please tell us about yourself',
            'bio.min' => 'Bio must be at least 50 characters',
            'expertise.required' => 'Please specify your area of expertise',
            'expertise.min' => 'Expertise must be at least 10 characters',
        ]);

        TeacherRequest::create([
            'user_id' => Auth::id(),
            'bio' => $this->bio,
            'expertise' => $this->expertise,
            'experience' => $this->experience,
            'linkedin' => $this->linkedin,
            'portfolio' => $this->portfolio,
            'status' => 'pending',
        ]);

        session()->flash('message', 'Your teacher request has been submitted! Our team will review it shortly.');
        
        return redirect()->route('student.dashboard');
    }

    public function render()
    {
        return view('livewire.student.become-teacher');
    }
}
