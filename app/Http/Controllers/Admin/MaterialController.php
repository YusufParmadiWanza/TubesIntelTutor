<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(): View
    {
        $materials = Material::orderBy('order')->paginate(10);
        return view('admin.materials.index', compact('materials'));
    }

    public function create(): View
    {
        $topics = $this->getTopics();
        return view('admin.materials.create', compact('topics'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content'     => ['required', 'string'],
            'topic'       => ['required', 'in:variables_data_types,operators,conditional_statements,loops,arrays,functions'],
            'order'       => ['required', 'integer', 'min:0'],
            'is_active'   => ['boolean'],
        ]);

        $validated['slug']      = Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active', true);

        Material::create($validated);

        return redirect()->route('admin.materials.index')
            ->with('success', 'Materi berhasil ditambahkan!');
    }

    public function show(Material $material): View
    {
        return view('admin.materials.show', compact('material'));
    }

    public function edit(Material $material): View
    {
        $topics = $this->getTopics();
        return view('admin.materials.edit', compact('material', 'topics'));
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content'     => ['required', 'string'],
            'topic'       => ['required', 'in:variables_data_types,operators,conditional_statements,loops,arrays,functions'],
            'order'       => ['required', 'integer', 'min:0'],
            'is_active'   => ['boolean'],
        ]);

        $validated['slug']      = Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $material->update($validated);

        return redirect()->route('admin.materials.index')
            ->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();
        return redirect()->route('admin.materials.index')
            ->with('success', 'Materi berhasil dihapus!');
    }

    private function getTopics(): array
    {
        return [
            'variables_data_types'   => 'Variables & Data Types',
            'operators'              => 'Operators',
            'conditional_statements' => 'Conditional Statements',
            'loops'                  => 'Loops',
            'arrays'                 => 'Arrays',
            'functions'              => 'Functions',
        ];
    }
}
