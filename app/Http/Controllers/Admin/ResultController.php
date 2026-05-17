<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function index(Request $request): View
    {
        $query = QuizAttempt::with(['user', 'quiz'])
            ->where('status', 'completed');

        // Optional filtering by category
        if ($request->filled('category')) {
            $query->where('knn_category', $request->category);
        }

        // Optional filtering by student
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $attempts = $query->latest()->paginate(15);
        $students = User::where('role', 'student')->orderBy('name')->get();

        return view('admin.results.index', compact('attempts', 'students'));
    }

    public function show(QuizAttempt $attempt): View
    {
        // Ensure it's a completed attempt
        if ($attempt->status !== 'completed') {
            abort(404);
        }

        $attempt->load([
            'user', 
            'quiz.material', 
            'answers.question.options',
            'recommendation'
        ]);

        return view('admin.results.show', compact('attempt'));
    }
}
