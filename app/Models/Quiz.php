<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'lesson_id',
        'title',
        'description',
        'duration_minutes',
        'passing_score',
        'max_attempts',
        'show_correct_answers',
        'is_published',
    ];

    protected $casts = [
        'show_correct_answers' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function attempts()
    {
        return $this->hasMany(Attempt::class);
    }

    public function getTotalPointsAttribute()
    {
        return $this->questions()->sum('points');
    }
}

