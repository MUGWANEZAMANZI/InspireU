<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Landing;
use App\Livewire\CourseDetails;

// Admin Routes
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\ManageUsers;
use App\Livewire\Admin\ManageCourses as AdminManageCourses;
use App\Livewire\Admin\ManageTeacherRequests;

// Teacher Routes
use App\Livewire\Teacher\Dashboard as TeacherDashboard;
use App\Livewire\Teacher\MyCourses as TeacherMyCourses;
use App\Livewire\Teacher\ManageCourseContent;
use App\Livewire\Teacher\ManageStudents;
use App\Livewire\Teacher\ManageQuiz;

// Student Routes
use App\Livewire\Student\Dashboard as StudentDashboard;
use App\Livewire\Student\MyCourses as StudentMyCourses;
use App\Livewire\Student\CourseViewer;
use App\Livewire\Student\TakeQuiz;
use App\Livewire\Student\ProcessPayment;
use App\Livewire\Student\BecomeTeacher;

// Public Routes
Route::get('/', Landing::class)->name('home');
Route::get('/courses', Landing::class)->name('courses');
Route::get('/course/{courseId}', CourseDetails::class)->name('course.details');

// Admin Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('/users', ManageUsers::class)->name('users');
    Route::get('/courses', AdminManageCourses::class)->name('courses');
    Route::get('/teacher-requests', ManageTeacherRequests::class)->name('teacher.requests');
});

// Teacher Routes
Route::middleware(['auth', 'verified'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', TeacherDashboard::class)->name('dashboard');
    Route::get('/courses', TeacherMyCourses::class)->name('courses');
    Route::get('/course/{courseId}/content', ManageCourseContent::class)->name('course.content');
    Route::get('/students/{courseId?}', ManageStudents::class)->name('students');
    Route::get('/course/{courseId}/module/{moduleId?}/quiz/{quizId?}', ManageQuiz::class)->name('quiz');
});

// Student Routes
Route::middleware(['auth', 'verified'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', StudentDashboard::class)->name('dashboard');
    Route::get('/my-courses', StudentMyCourses::class)->name('courses');
    Route::get('/course/{courseId}', CourseViewer::class)->name('course.viewer');
    Route::get('/certificate/{courseId}', \App\Livewire\Student\Certificate::class)->name('certificate');
    Route::get('/payment/{enrollmentId}', ProcessPayment::class)->name('payment');
    Route::get('/quiz/{quizId}', TakeQuiz::class)->name('quiz');
    Route::get('/become-teacher', BecomeTeacher::class)->name('become.teacher');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
