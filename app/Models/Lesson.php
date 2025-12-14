<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'title',
        'description',
        'content_type',
        'video_url',
        'document_url',
        'content',
        'duration_minutes',
        'order',
        'is_free_preview',
        'is_published',
        'is_downloadable',
    ];

    protected $casts = [
        'is_free_preview' => 'boolean',
        'is_published' => 'boolean',
        'is_downloadable' => 'boolean',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    // Check if user completed this lesson
    public function isCompletedBy($userId)
    {
        return $this->progress()
            ->where('student_id', $userId)
            ->where('is_completed', true)
            ->exists();
    }
}
