<?php

namespace App\Livewire\Teacher;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ManageQuiz extends Component
{
    public $courseId;
    public $moduleId;
    public $quizId;
    public $quiz;
    public $showQuizModal = false;
    public $showQuestionModal = false;
    
    // Quiz fields
    public $title = '';
    public $description = '';
    public $duration_minutes = 30;
    public $passing_score = 70;
    public $max_attempts = 3;
    public $show_correct_answers = true;
    public $is_published = false;
    
    // Question fields
    public $questionId;
    public $question = '';
    public $type = 'multiple_choice';
    public $options = ['', '', '', ''];
    public $correct_answer = '';
    public $points = 1;
    public $order = 0;

    public function mount($courseId, $moduleId = null, $quizId = null)
    {
        $this->courseId = $courseId;
        $this->moduleId = $moduleId;
        $this->quizId = $quizId;

        if ($quizId) {
            $this->quiz = Quiz::with('questions')->findOrFail($quizId);
            $this->loadQuiz();
        }
    }

    public function loadQuiz()
    {
        $this->title = $this->quiz->title;
        $this->description = $this->quiz->description;
        $this->duration_minutes = $this->quiz->duration_minutes;
        $this->passing_score = $this->quiz->passing_score;
        $this->max_attempts = $this->quiz->max_attempts;
        $this->show_correct_answers = $this->quiz->show_correct_answers;
        $this->is_published = $this->quiz->is_published;
    }

    public function saveQuiz()
    {
        $this->validate([
            'title' => 'required|min:3',
            'duration_minutes' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
            'max_attempts' => 'required|integer|min:1',
        ]);

        $data = [
            'module_id' => $this->moduleId,
            'title' => $this->title,
            'description' => $this->description,
            'duration_minutes' => $this->duration_minutes,
            'passing_score' => $this->passing_score,
            'max_attempts' => $this->max_attempts,
            'show_correct_answers' => $this->show_correct_answers,
            'is_published' => $this->is_published,
        ];

        if ($this->quizId) {
            $this->quiz->update($data);
        } else {
            $this->quiz = Quiz::create($data);
            $this->quizId = $this->quiz->id;
        }

        $this->showQuizModal = false;
        session()->flash('message', 'Quiz saved successfully.');
    }

    public function openQuestionModal($questionId = null)
    {
        $this->resetQuestionForm();
        
        if ($questionId) {
            $question = Question::findOrFail($questionId);
            $this->questionId = $question->id;
            $this->question = $question->question;
            $this->type = $question->type;
            $this->options = $question->options ?? ['', '', '', ''];
            $this->correct_answer = $question->correct_answer;
            $this->points = $question->points;
            $this->order = $question->order;
        }
        
        $this->showQuestionModal = true;
    }

    public function saveQuestion()
    {
        $this->validate([
            'question' => 'required|min:5',
            'type' => 'required|in:multiple_choice,true_false,short_answer',
            'correct_answer' => 'required',
            'points' => 'required|integer|min:1',
        ]);

        $data = [
            'quiz_id' => $this->quizId,
            'question' => $this->question,
            'type' => $this->type,
            'options' => $this->type === 'multiple_choice' ? array_filter($this->options) : null,
            'correct_answer' => $this->correct_answer,
            'points' => $this->points,
            'order' => $this->order,
        ];

        if ($this->questionId) {
            Question::findOrFail($this->questionId)->update($data);
        } else {
            Question::create($data);
        }

        $this->showQuestionModal = false;
        $this->resetQuestionForm();
        $this->mount($this->courseId, $this->moduleId, $this->quizId);
    }

    public function deleteQuestion($id)
    {
        Question::findOrFail($id)->delete();
        $this->mount($this->courseId, $this->moduleId, $this->quizId);
    }

    public function resetQuestionForm()
    {
        $this->questionId = null;
        $this->question = '';
        $this->type = 'multiple_choice';
        $this->options = ['', '', '', ''];
        $this->correct_answer = '';
        $this->points = 1;
        $this->order = 0;
    }

    public function render()
    {
        return view('livewire.teacher.manage-quiz');
    }
}
