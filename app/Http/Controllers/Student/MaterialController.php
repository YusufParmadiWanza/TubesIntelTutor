<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\StudentLevel;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(): View
    {
        // GET STUDENT'S CURRENT LEVEL (Rule-Based Adaptive Learning Logic)
        $latestLevel = StudentLevel::where('user_id', Auth::id())->latest()->first();
        $currentLevel = $latestLevel ? $latestLevel->level : 'rendah'; // Default to beginner

        // Apply rules based on student level
        $query = Material::where('is_active', true)->orderBy('order');

        if ($currentLevel === 'rendah') {
            // Rule: IF level = rendah THEN show beginner materials only
            $query->where('difficulty_level', 'rendah');
            $ruleMessage = 'Berdasarkan tingkat kemampuan Anda (Pemula), sistem menampilkan materi dasar. Selesaikan kuis remedial untuk membuka level selanjutnya.';
        } elseif ($currentLevel === 'sedang') {
            // Rule: IF level = sedang THEN show intermediate materials (and beginner)
            $query->whereIn('difficulty_level', ['rendah', 'sedang']);
            $ruleMessage = 'Berdasarkan tingkat kemampuan Anda (Menengah), sistem telah membuka materi tingkat menengah. Terus berlatih!';
        } else {
            // Rule: IF level = tinggi THEN show advanced materials (and all others)
            // No filter, show all
            $ruleMessage = 'Luar Biasa! Sebagai siswa tingkat Mahir (Tinggi), seluruh akses materi lanjutan dan tantangan telah terbuka untuk Anda.';
        }

        $materials = $query->get();
            
        return view('student.materials.index', compact('materials', 'currentLevel', 'ruleMessage'));
    }

    public function show(string $slug): View
    {
        $material = Material::where('slug', $slug)
            ->where('is_active', true)
            ->with(['quizzes' => function ($query) {
                $query->where('is_active', true);
            }])
            ->firstOrFail();

        // Get next and previous materials for navigation
        $previous = Material::where('is_active', true)
            ->where('order', '<', $material->order)
            ->orderByDesc('order')
            ->first();
            
        $next = Material::where('is_active', true)
            ->where('order', '>', $material->order)
            ->orderBy('order')
            ->first();

        return view('student.materials.show', compact('material', 'previous', 'next'));
    }
}
