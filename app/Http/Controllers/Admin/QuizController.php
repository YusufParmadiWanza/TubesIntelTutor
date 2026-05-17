<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $quizzes = Quiz::with('material')->latest()->paginate(10);
        return view('admin.quizzes.index', compact('quizzes'));
    }

    public function create(): View
    {
        $materials = Material::where('is_active', true)->orderBy('order')->get();
        return view('admin.quizzes.create', compact('materials'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'material_id'      => ['required', 'exists:materials,id'],
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'passing_score'    => ['required', 'integer', 'min:0', 'max:100'],
            'is_active'        => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Quiz::create($validated);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Kuis berhasil ditambahkan!');
    }

    public function show(Quiz $quiz): View
    {
        $quiz->load(['material', 'questions.options']);
        return view('admin.quizzes.show', compact('quiz'));
    }

    public function edit(Quiz $quiz): View
    {
        $materials = Material::where('is_active', true)->orderBy('order')->get();
        return view('admin.quizzes.edit', compact('quiz', 'materials'));
    }

    public function update(Request $request, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validate([
            'material_id'      => ['required', 'exists:materials,id'],
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'passing_score'    => ['required', 'integer', 'min:0', 'max:100'],
            'is_active'        => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $quiz->update($validated);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Kuis berhasil diperbarui!');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $quiz->delete();
        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Kuis berhasil dihapus!');
    }
}
