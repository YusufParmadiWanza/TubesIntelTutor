<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recommendation;
use App\Models\StudentLevel;
use App\Models\User;
use App\Services\RecommendationService;
use Illuminate\View\View;

/**
 * Admin RecommendationController
 *
 * Allows admins to view all student recommendations,
 * monitor adaptive system activity, and see student level distributions.
 */
class RecommendationController extends Controller
{
    private RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Display all recommendations with student and attempt details.
     */
    public function index(): View
    {
        // Paginated recommendations with relationships
        $recommendations = Recommendation::with(['user', 'quizAttempt.quiz'])
            ->latest()
            ->paginate(15);

        // Student level distribution (latest level per student)
        $levelDistribution = StudentLevel::selectRaw('level, COUNT(*) as total')
            ->groupBy('level')
            ->pluck('total', 'level')
            ->toArray();

        // Fill missing levels with 0
        $levelDistribution = array_merge(
            ['rendah' => 0, 'sedang' => 0, 'tinggi' => 0],
            $levelDistribution
        );

        // Get students with their current (latest) level
        $studentsWithLevel = User::where('role', 'student')
            ->with(['studentLevels' => function ($q) {
                $q->latest()->limit(1);
            }])
            ->get()
            ->map(function ($student) {
                $latest = $student->studentLevels->first();
                $student->current_level    = $latest?->level ?? null;
                $student->level_updated_at = $latest?->created_at ?? null;
                return $student;
            });

        // Adaptive rules from service (for display)
        $adaptiveRules = $this->recommendationService->getAdaptiveRules();

        // Category info for display
        $categoryInfoMap = [
            'Low'    => $this->recommendationService->getCategoryInfo('Low'),
            'Medium' => $this->recommendationService->getCategoryInfo('Medium'),
            'High'   => $this->recommendationService->getCategoryInfo('High'),
        ];

        return view('admin.recommendations.index', compact(
            'recommendations',
            'levelDistribution',
            'studentsWithLevel',
            'adaptiveRules',
            'categoryInfoMap'
        ));
    }

    /**
     * Show a single recommendation in detail.
     */
    public function show(Recommendation $recommendation): View
    {
        $recommendation->load(['user', 'quizAttempt.quiz', 'quizAttempt.answers.question']);

        $categoryInfo = $this->recommendationService->getCategoryInfo($recommendation->category);

        return view('admin.recommendations.show', compact('recommendation', 'categoryInfo'));
    }
}
