<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttemptAnswer;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\StudentLevel;
use App\Services\KNNService;
use App\Services\RecommendationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    private KNNService $knnService;
    private RecommendationService $recommendationService;

    public function __construct(KNNService $knnService, RecommendationService $recommendationService)
    {
        $this->knnService = $knnService;
        $this->recommendationService = $recommendationService;
    }

    public function show(Quiz $quiz): View
    {
        if (!$quiz->is_active) {
            abort(404, 'Kuis tidak aktif.');
        }

        $quiz->load('material');
        
        // Check if there's an ongoing attempt
        $ongoingAttempt = QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->where('status', 'in_progress')
            ->first();

        // Check if student already passed this quiz (Medium or High)
        $passedAttempt = QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->where('status', 'completed')
            ->whereIn('knn_category', ['Medium', 'High'])
            ->first();

        return view('student.quizzes.show', compact('quiz', 'ongoingAttempt', 'passedAttempt'));
    }

    public function start(Quiz $quiz): RedirectResponse
    {
        if (!$quiz->is_active) {
            return back()->with('error', 'Kuis ini tidak tersedia saat ini.');
        }

        // Check if there's an ongoing attempt
        $ongoingAttempt = QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->where('status', 'in_progress')
            ->first();

        if ($ongoingAttempt) {
            return redirect()->route('student.quizzes.take', $ongoingAttempt->id);
        }

        // Check if student already passed this quiz (Medium or High)
        $passedAttempt = QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->where('status', 'completed')
            ->whereIn('knn_category', ['Medium', 'High'])
            ->first();

        if ($passedAttempt) {
            return back()->with('error', 'Anda sudah mendapatkan nilai Cukup/Sangat Baik (Medium/High) pada kuis ini dan tidak dapat mengulangnya lagi.');
        }

        // Create new attempt
        $attempt = QuizAttempt::create([
            'user_id'    => Auth::id(),
            'quiz_id'    => $quiz->id,
            'started_at' => now(),
            'status'     => 'in_progress',
        ]);

        return redirect()->route('student.quizzes.take', $attempt->id);
    }

    public function take(QuizAttempt $attempt): View|RedirectResponse
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        if ($attempt->status === 'completed') {
            return redirect()->route('student.quizzes.result', $attempt->id);
        }

        $quiz = $attempt->quiz()->with('questions.options')->first();
        
        // Check if time is up
        $timeLimit = $quiz->duration_minutes * 60;
        $elapsed = now()->diffInSeconds($attempt->started_at);
        
        if ($elapsed >= $timeLimit) {
            // Auto submit if time is up
            return $this->processSubmission($attempt, []);
        }

        $remainingSeconds = $timeLimit - $elapsed;

        return view('student.quizzes.take', compact('attempt', 'quiz', 'remainingSeconds'));
    }

    public function submit(Request $request, QuizAttempt $attempt): RedirectResponse
    {
        if ($attempt->user_id !== Auth::id() || $attempt->status === 'completed') {
            abort(403);
        }

        $answers = $request->input('answers', []);
        
        return $this->processSubmission($attempt, $answers);
    }

    private function processSubmission(QuizAttempt $attempt, array $submittedAnswers): RedirectResponse
    {
        return DB::transaction(function () use ($attempt, $submittedAnswers) {
            $quiz = $attempt->quiz()->with('questions')->first();
            $questions = $quiz->questions;
            
            $totalQuestions = $questions->count();
            $correctAnswers = 0;
            $wrongAnswers = 0;

            foreach ($questions as $question) {
                $selectedOption = $submittedAnswers[$question->id] ?? null;
                $isCorrect = $selectedOption === $question->correct_option_key;

                if ($isCorrect) {
                    $correctAnswers++;
                } else {
                    $wrongAnswers++;
                }

                AttemptAnswer::create([
                    'quiz_attempt_id'     => $attempt->id,
                    'question_id'         => $question->id,
                    'selected_option_key' => $selectedOption,
                    'is_correct'          => $isCorrect,
                ]);
            }

            // Calculate metrics
            $score = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;
            
            $finishedAt = now();
            $durationSeconds = $finishedAt->diffInSeconds($attempt->started_at);
            
            // Limit duration to max allowed time + small buffer
            $maxDuration = ($quiz->duration_minutes * 60) + 10;
            if ($durationSeconds > $maxDuration) {
                $durationSeconds = $maxDuration;
            }

            // Call KNN Service to classify
            $knnCategory = $this->knnService->classify(
                $score, 
                $wrongAnswers, 
                $durationSeconds
            );

            // Update attempt
            $attempt->update([
                'finished_at'      => $finishedAt,
                'duration_seconds' => $durationSeconds,
                'total_questions'  => $totalQuestions,
                'correct_answers'  => $correctAnswers,
                'wrong_answers'    => $wrongAnswers,
                'score'            => $score,
                'knn_category'     => $knnCategory,
                'status'           => 'completed',
            ]);

            // Generate Recommendation
            $this->recommendationService->generateRecommendation($attempt);

            // Record student level history for adaptive tracking
            StudentLevel::create([
                'user_id'         => $attempt->user_id,
                'level'           => StudentLevel::fromKnnCategory($knnCategory),
                'quiz_attempt_id' => $attempt->id,
            ]);

            return redirect()->route('student.quizzes.result', $attempt->id)
                ->with('success', 'Kuis berhasil diselesaikan!');
        });
    }

    public function result(QuizAttempt $attempt): View
    {
        if ($attempt->user_id !== Auth::id() || $attempt->status !== 'completed') {
            abort(403);
        }

        $attempt->load([
            'quiz', 
            'answers.question.options',
            'recommendation'
        ]);

        $categoryInfo = $this->recommendationService->getCategoryInfo($attempt->knn_category);

        // Fetch detailed KNN calculation for educational display
        $knnDetails = $this->knnService->classifyWithDetails(
            (float) $attempt->score,
            $attempt->wrong_answers,
            $attempt->duration_seconds
        );

        return view('student.quizzes.result', compact('attempt', 'categoryInfo', 'knnDetails'));
    }
}
