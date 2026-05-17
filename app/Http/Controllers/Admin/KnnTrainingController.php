<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnnTraining;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KnnTrainingController extends Controller
{
    public function index(): View
    {
        $trainings = KnnTraining::latest()->paginate(15);
        return view('admin.knn_trainings.index', compact('trainings'));
    }

    public function create(): View
    {
        return view('admin.knn_trainings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'score'              => ['required', 'numeric', 'min:0', 'max:100'],
            'wrong_answer_count' => ['required', 'integer', 'min:0'],
            'duration_seconds'   => ['required', 'integer', 'min:1'],
            'category'           => ['required', 'in:Low,Medium,High'],
            'label'              => ['nullable', 'string', 'max:255'],
        ]);

        KnnTraining::create($validated);

        return redirect()->route('admin.knn-trainings.index')
            ->with('success', 'Data training KNN berhasil ditambahkan!');
    }

    public function edit(KnnTraining $knnTraining): View
    {
        return view('admin.knn_trainings.edit', compact('knnTraining'));
    }

    public function update(Request $request, KnnTraining $knnTraining): RedirectResponse
    {
        $validated = $request->validate([
            'score'              => ['required', 'numeric', 'min:0', 'max:100'],
            'wrong_answer_count' => ['required', 'integer', 'min:0'],
            'duration_seconds'   => ['required', 'integer', 'min:1'],
            'category'           => ['required', 'in:Low,Medium,High'],
            'label'              => ['nullable', 'string', 'max:255'],
        ]);

        $knnTraining->update($validated);

        return redirect()->route('admin.knn-trainings.index')
            ->with('success', 'Data training KNN berhasil diperbarui!');
    }

    public function destroy(KnnTraining $knnTraining): RedirectResponse
    {
        $knnTraining->delete();
        return redirect()->route('admin.knn-trainings.index')
            ->with('success', 'Data training KNN berhasil dihapus!');
    }
}
