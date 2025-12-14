<?php

namespace App\Livewire\Student;

use App\Models\Quiz;
use App\Models\Attempt;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TakeQuiz extends Component
{
    public $quizId;
    public $quiz;
    public $attempt;
    public $answers = [];
    public $currentQuestion = 0;
    public $isCompleted = false;
    public $result;

    public function mount($quizId)
    {
        $this->quizId = $quizId;
        $this->quiz = Quiz::with('questions')->findOrFail($quizId);

        // Check if student has attempts left
        $attemptCount = Attempt::where('quiz_id', $quizId)
            ->where('student_id', Auth::id())
            ->count();

        if ($attemptCount >= $this->quiz->max_attempts) {
            session()->flash('error', 'You have used all your attempts for this quiz.');
            return redirect()->back();
        }

        // Create new attempt
        $this->attempt = Attempt::create([
            'student_id' => Auth::id(),
            'quiz_id' => $quizId,
            'started_at' => now(),
            'total_points' => $this->quiz->total_points,
        ]);

        // Initialize answers array
        foreach ($this->quiz->questions as $question) {
            $this->answers[$question->id] = '';
        }
    }

    public function nextQuestion()
    {
        if ($this->currentQuestion < count($this->quiz->questions) - 1) {
            $this->currentQuestion++;
        }
    }

    public function previousQuestion()
    {
        if ($this->currentQuestion > 0) {
            $this->currentQuestion--;
        }
    }

    public function submitQuiz()
    {
        $score = 0;
        $totalPoints = 0;

        foreach ($this->quiz->questions as $question) {
            $totalPoints += $question->points;
            $studentAnswer = $this->answers[$question->id] ?? '';
            
            if ($this->checkAnswer($question, $studentAnswer)) {
                $score += $question->points;
            }
        }

        $percentage = $totalPoints > 0 ? ($score / $totalPoints) * 100 : 0;
        $isPassed = $percentage >= $this->quiz->passing_score;

        $this->attempt->update([
            'score' => $score,
            'total_points' => $totalPoints,
            'percentage' => $percentage,
            'answers' => $this->answers,
            'completed_at' => now(),
            'is_passed' => $isPassed,
        ]);

        $this->result = [
            'score' => $score,
            'total_points' => $totalPoints,
            'percentage' => round($percentage, 2),
            'is_passed' => $isPassed,
        ];

        $this->isCompleted = true;
    }

    private function checkAnswer($question, $studentAnswer)
    {
        if ($question->type === 'true_false' || $question->type === 'multiple_choice') {
            return strtolower(trim($studentAnswer)) === strtolower(trim($question->correct_answer));
        }

        // For short answer, do a case-insensitive comparison
        return strtolower(trim($studentAnswer)) === strtolower(trim($question->correct_answer));
    }

    public function render()
    {
        return view('livewire.student.take-quiz');
    }
}
