<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function create(Request $request): View
    {
        $quizId = $request->query('quiz_id');
        $quiz = Quiz::findOrFail($quizId);
        
        return view('admin.questions.create', compact('quiz'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quiz_id'            => ['required', 'exists:quizzes,id'],
            'question_text'      => ['required', 'string'],
            'correct_option_key' => ['required', 'in:A,B,C,D'],
            'explanation'        => ['nullable', 'string'],
            'order'              => ['required', 'integer', 'min:0'],
            'options'            => ['required', 'array', 'size:4'],
            'options.A'          => ['required', 'string'],
            'options.B'          => ['required', 'string'],
            'options.C'          => ['required', 'string'],
            'options.D'          => ['required', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $question = Question::create([
                'quiz_id'            => $validated['quiz_id'],
                'question_text'      => $validated['question_text'],
                'correct_option_key' => $validated['correct_option_key'],
                'explanation'        => $validated['explanation'],
                'order'              => $validated['order'],
            ]);

            foreach ($validated['options'] as $key => $text) {
                Option::create([
                    'question_id' => $question->id,
                    'option_key'  => $key,
                    'option_text' => $text,
                ]);
            }
        });

        return redirect()->route('admin.quizzes.show', $validated['quiz_id'])
            ->with('success', 'Pertanyaan berhasil ditambahkan!');
    }

    public function edit(Question $question): View
    {
        $question->load('options', 'quiz');
        
        // Format options for the form
        $options = $question->options->pluck('option_text', 'option_key')->toArray();
        
        return view('admin.questions.edit', compact('question', 'options'));
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $validated = $request->validate([
            'question_text'      => ['required', 'string'],
            'correct_option_key' => ['required', 'in:A,B,C,D'],
            'explanation'        => ['nullable', 'string'],
            'order'              => ['required', 'integer', 'min:0'],
            'options'            => ['required', 'array', 'size:4'],
            'options.A'          => ['required', 'string'],
            'options.B'          => ['required', 'string'],
            'options.C'          => ['required', 'string'],
            'options.D'          => ['required', 'string'],
        ]);

        DB::transaction(function () use ($validated, $question) {
            $question->update([
                'question_text'      => $validated['question_text'],
                'correct_option_key' => $validated['correct_option_key'],
                'explanation'        => $validated['explanation'],
                'order'              => $validated['order'],
            ]);

            foreach ($validated['options'] as $key => $text) {
                $question->options()->updateOrCreate(
                    ['option_key' => $key],
                    ['option_text' => $text]
                );
            }
        });

        return redirect()->route('admin.quizzes.show', $question->quiz_id)
            ->with('success', 'Pertanyaan berhasil diperbarui!');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $quizId = $question->quiz_id;
        $question->delete();
        
        return redirect()->route('admin.quizzes.show', $quizId)
            ->with('success', 'Pertanyaan berhasil dihapus!');
    }
}
