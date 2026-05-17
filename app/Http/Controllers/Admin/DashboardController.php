<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnnTraining;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with system-wide statistics.
     */
    public function index(): View
    {
        // Aggregate statistics
        $stats = [
            'total_students'  => User::where('role', 'student')->count(),
            'total_quizzes'   => Quiz::count(),
            'total_materials' => Material::count(),
            'total_attempts'  => QuizAttempt::where('status', 'completed')->count(),
        ];

        // KNN classification distribution
        $classificationStats = QuizAttempt::where('status', 'completed')
            ->whereNotNull('knn_category')
            ->selectRaw('knn_category, COUNT(*) as count')
            ->groupBy('knn_category')
            ->pluck('count', 'knn_category')
            ->toArray();

        // Recent quiz attempts (last 10)
        $recentAttempts = QuizAttempt::with(['user', 'quiz'])
            ->where('status', 'completed')
            ->latest()
            ->limit(10)
            ->get();

        // Score distribution (for chart)
        $scoreRanges = [
            '0-20'   => QuizAttempt::where('status', 'completed')->whereBetween('score', [0, 20])->count(),
            '21-40'  => QuizAttempt::where('status', 'completed')->whereBetween('score', [21, 40])->count(),
            '41-60'  => QuizAttempt::where('status', 'completed')->whereBetween('score', [41, 60])->count(),
            '61-80'  => QuizAttempt::where('status', 'completed')->whereBetween('score', [61, 80])->count(),
            '81-100' => QuizAttempt::where('status', 'completed')->whereBetween('score', [81, 100])->count(),
        ];

        // Top performing students
        $topStudents = User::where('role', 'student')
            ->withCount('quizAttempts')
            ->withAvg(['quizAttempts' => function ($q) {
                $q->where('status', 'completed');
            }], 'score')
            ->orderByDesc('quiz_attempts_avg_score')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'classificationStats',
            'recentAttempts',
            'scoreRanges',
            'topStudents'
        ));
    }
}
