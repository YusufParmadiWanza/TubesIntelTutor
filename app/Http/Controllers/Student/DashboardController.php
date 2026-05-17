<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\QuizAttempt;
use App\Models\Recommendation;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    public function index(): View
    {
        $user = Auth::user();

        // Get user's latest completed attempts
        $recentAttempts = QuizAttempt::with('quiz.material')
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->latest()
            ->limit(5)
            ->get();

        // Get user's statistics
        $stats = [
            'quizzes_taken' => QuizAttempt::where('user_id', $user->id)
                ->where('status', 'completed')
                ->count(),
            'average_score' => QuizAttempt::where('user_id', $user->id)
                ->where('status', 'completed')
                ->avg('score') ?? 0,
            'highest_score' => QuizAttempt::where('user_id', $user->id)
                ->where('status', 'completed')
                ->max('score') ?? 0,
        ];

        // Get latest recommendation
        $latestRecommendation = Recommendation::where('user_id', $user->id)
            ->latest()
            ->first();

        // Get suggested materials based on recommendation
        $suggestedMaterials = collect();
        $categoryInfo = null;

        if ($latestRecommendation) {
            $categoryInfo = $this->recommendationService->getCategoryInfo($latestRecommendation->category);
            
            if (!empty($latestRecommendation->suggested_materials)) {
                $suggestedMaterials = Material::whereIn('id', $latestRecommendation->suggested_materials)
                    ->where('is_active', true)
                    ->get();
            }
        }

        // Available new materials (that student hasn't taken quizzes for)
        $takenMaterialIds = QuizAttempt::where('user_id', $user->id)
            ->where('status', 'completed')
            ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
            ->pluck('quizzes.material_id')
            ->toArray();

        $newMaterials = Material::whereNotIn('id', $takenMaterialIds)
            ->where('is_active', true)
            ->orderBy('order')
            ->limit(3)
            ->get();

        // For chart data
        $chartData = QuizAttempt::where('user_id', $user->id)
            ->where('status', 'completed')
            ->oldest()
            ->limit(10)
            ->get(['score', 'created_at'])
            ->map(function ($attempt) {
                return [
                    'date'  => $attempt->created_at->format('d M'),
                    'score' => (float) $attempt->score,
                ];
            });

        return view('student.dashboard', compact(
            'recentAttempts',
            'stats',
            'latestRecommendation',
            'categoryInfo',
            'suggestedMaterials',
            'newMaterials',
            'chartData'
        ));
    }
}
