<?php

namespace App\Livewire\Teacher;

use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ManageCourseContent extends Component
{
    public $courseId;
    public $course;
    public $showModuleModal = false;
    public $showLessonModal = false;
    public $moduleId;
    public $selectedModuleId;
    
    // Module fields
    public $module_title = '';
    public $module_description = '';
    public $module_order = 0;
    public $is_module_published = false;
    
    // Lesson fields
    public $lesson_title = '';
    public $lesson_description = '';
    public $content_type = 'video';
    public $video_url = '';
    public $document_url = '';
    public $lesson_content = '';
    public $duration_minutes = '';
    public $lesson_order = 0;
    public $is_free_preview = false;
    public $is_lesson_published = false;
    public $is_downloadable = false;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
        $this->course = Course::where('teacher_id', Auth::id())
            ->with(['modules.lessons'])
            ->findOrFail($courseId);
    }

    // Module methods
    public function openModuleModal($moduleId = null)
    {
        $this->resetModuleForm();
        if ($moduleId) {
            $module = Module::where('course_id', $this->courseId)->findOrFail($moduleId);
            $this->moduleId = $module->id;
            $this->module_title = $module->title;
            $this->module_description = $module->description;
            $this->module_order = $module->order;
            $this->is_module_published = $module->is_published;
        }
        $this->showModuleModal = true;
    }

    public function saveModule()
    {
        $this->validate([
            'module_title' => 'required|min:3',
            'module_description' => 'nullable|string',
            'module_order' => 'required|integer',
        ]);

        $data = [
            'course_id' => $this->courseId,
            'title' => $this->module_title,
            'description' => $this->module_description,
            'order' => $this->module_order,
            'is_published' => $this->is_module_published,
        ];

        if ($this->moduleId) {
            Module::findOrFail($this->moduleId)->update($data);
        } else {
            Module::create($data);
        }

        $this->showModuleModal = false;
        $this->resetModuleForm();
        $this->mount($this->courseId);
    }

    public function deleteModule($id)
    {
        Module::findOrFail($id)->delete();
        $this->mount($this->courseId);
    }

    public function resetModuleForm()
    {
        $this->moduleId = null;
        $this->module_title = '';
        $this->module_description = '';
        $this->module_order = 0;
        $this->is_module_published = false;
    }

    // Lesson methods
    public function openLessonModal($moduleId, $lessonId = null)
    {
        $this->resetLessonForm();
        $this->selectedModuleId = $moduleId;
        
        if ($lessonId) {
            $lesson = Lesson::where('module_id', $moduleId)->findOrFail($lessonId);
            $this->lesson_title = $lesson->title;
            $this->lesson_description = $lesson->description;
            $this->content_type = $lesson->content_type;
            $this->video_url = $lesson->video_url;
            $this->document_url = $lesson->document_url;
            $this->lesson_content = $lesson->content;
            $this->duration_minutes = $lesson->duration_minutes;
            $this->lesson_order = $lesson->order;
            $this->is_free_preview = $lesson->is_free_preview;
            $this->is_lesson_published = $lesson->is_published;
            $this->is_downloadable = $lesson->is_downloadable;
        }
        
        $this->showLessonModal = true;
    }

    public function saveLesson()
    {
        $this->validate([
            'lesson_title' => 'required|min:3',
            'content_type' => 'required|in:video,document,external',
            'video_url' => 'nullable|url',
            'document_url' => 'nullable|url',
        ]);

        Lesson::create([
            'module_id' => $this->selectedModuleId,
            'title' => $this->lesson_title,
            'description' => $this->lesson_description,
            'content_type' => $this->content_type,
            'video_url' => $this->video_url,
            'document_url' => $this->document_url,
            'content' => $this->lesson_content,
            'duration_minutes' => $this->duration_minutes,
            'order' => $this->lesson_order,
            'is_free_preview' => $this->is_free_preview,
            'is_published' => $this->is_lesson_published,
            'is_downloadable' => $this->is_downloadable,
        ]);

        $this->showLessonModal = false;
        $this->resetLessonForm();
        $this->mount($this->courseId);
    }

    public function deleteLesson($id)
    {
        Lesson::findOrFail($id)->delete();
        $this->mount($this->courseId);
    }

    public function resetLessonForm()
    {
        $this->lesson_title = '';
        $this->lesson_description = '';
        $this->content_type = 'video';
        $this->video_url = '';
        $this->document_url = '';
        $this->lesson_content = '';
        $this->duration_minutes = '';
        $this->lesson_order = 0;
        $this->is_free_preview = false;
        $this->is_lesson_published = false;
        $this->is_downloadable = false;
    }

    public function render()
    {
        return view('livewire.teacher.manage-course-content');
    }
}
