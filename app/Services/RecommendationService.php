<?php

namespace App\Services;

use App\Models\Material;
use App\Models\QuizAttempt;
use App\Models\Recommendation;

/**
 * RecommendationService - Adaptive Learning Recommendation Engine
 *
 * Generates personalized learning recommendations based on KNN classification.
 * Implements the Pedagogical Model component of the ITS.
 *
 * Rule-Based Adaptive Logic:
 *   IF level = Low (rendah)   → show rendah materials + remedial note
 *   IF level = Medium (sedang) → show sedang materials + practice note
 *   IF level = High (tinggi)  → show tinggi materials + challenge note
 */
class RecommendationService
{
    /**
     * Generate and save a recommendation for a quiz attempt based on its KNN category.
     *
     * @param  QuizAttempt  $attempt  The completed quiz attempt
     * @return Recommendation         The generated recommendation
     */
    public function generateRecommendation(QuizAttempt $attempt): Recommendation
    {
        $category = $attempt->knn_category;

        // Get appropriate materials based on category + difficulty_level
        $suggestedMaterialIds = $this->getSuggestedMaterials($category, $attempt);

        // Build recommendation text
        $recommendationText = $this->buildRecommendationText($category, $attempt);

        // Save and return the recommendation
        return Recommendation::create([
            'quiz_attempt_id'     => $attempt->id,
            'user_id'             => $attempt->user_id,
            'category'            => $category,
            'recommendation_text' => $recommendationText,
            'suggested_materials' => $suggestedMaterialIds,
        ]);
    }

    /**
     * Build the recommendation text based on category and performance.
     */
    private function buildRecommendationText(string $category, QuizAttempt $attempt): string
    {
        $quizTitle = $attempt->quiz->title ?? 'this quiz';
        $score     = number_format($attempt->score, 1);

        return match ($category) {
            'Low' => sprintf(
                'Skor kamu %s%% pada "%s" — kamu perlu lebih banyak latihan. ' .
                'Kami merekomendasikan kamu untuk mengulang kembali materi dasar (Tingkat Pemula), ' .
                'membaca ulang penjelasan setiap topik dengan seksama, dan ' .
                'mengerjakan kuis remedial yang tersedia. ' .
                'Jangan menyerah — setiap ahli pernah menjadi pemula!',
                $score,
                $quizTitle
            ),
            'Medium' => sprintf(
                'Skor kamu %s%% pada "%s" — hasil yang cukup baik! ' .
                'Kamu sudah memahami dasar-dasarnya, namun masih ada ruang untuk berkembang. ' .
                'Kami menyarankan kamu untuk berlatih lebih banyak soal-soal latihan (Tingkat Menengah), ' .
                'fokus pada topik yang masih lemah, dan coba tantang dirimu dengan materi berikutnya.',
                $score,
                $quizTitle
            ),
            'High' => sprintf(
                'Luar biasa! Skor kamu %s%% pada "%s" — performa yang sangat baik! ' .
                'Kamu telah menguasai topik ini dengan sangat baik. ' .
                'Kami merekomendasikan kamu untuk menjelajahi topik-topik lanjutan (Tingkat Mahir), ' .
                'mencoba soal-soal yang lebih menantang, dan berbagi pengetahuanmu dengan teman-teman.',
                $score,
                $quizTitle
            ),
            default => 'Terus semangat belajar dan tingkatkan kemampuanmu!'
        };
    }

    /**
     * Get suggested material IDs based on performance category.
     *
     * Adaptive Rule:
     *  - Low    → difficulty_level = 'rendah' (materials for beginners)
     *  - Medium → difficulty_level = 'sedang' (intermediate materials)
     *  - High   → difficulty_level = 'tinggi' (advanced/challenge materials)
     *
     * Falls back to order-based selection if difficulty_level has no matches.
     *
     * @return array<int> Array of material IDs
     */
    private function getSuggestedMaterials(string $category, QuizAttempt $attempt): array
    {
        $currentMaterial = $attempt->quiz->material ?? null;

        // Map KNN category to difficulty level
        $targetDifficulty = match ($category) {
            'Low'    => 'rendah',
            'Medium' => 'sedang',
            'High'   => 'tinggi',
            default  => 'sedang',
        };

        // Primary: match by difficulty_level
        $query = Material::where('is_active', true)
                         ->where('difficulty_level', $targetDifficulty);

        // Exclude current material if exists
        if ($currentMaterial) {
            $query->where('id', '!=', $currentMaterial->id);
        }

        $materials = $query->orderBy('order')->limit(3)->pluck('id')->toArray();

        // Fallback: if no difficulty-matched materials, use order-based logic (original logic)
        if (empty($materials)) {
            $materials = $this->getFallbackMaterials($category, $currentMaterial);
        }

        return $materials;
    }

    /**
     * Fallback logic using order-based material selection (pre-difficulty_level approach).
     */
    private function getFallbackMaterials(string $category, ?object $currentMaterial): array
    {
        return match ($category) {
            'Low' => Material::where('is_active', true)
                ->when($currentMaterial, function ($query) use ($currentMaterial) {
                    return $query->where('topic', $currentMaterial->topic)
                                 ->orWhere('order', '<', $currentMaterial->order);
                })
                ->orderBy('order')
                ->limit(3)
                ->pluck('id')
                ->toArray(),

            'Medium' => Material::where('is_active', true)
                ->when($currentMaterial, function ($query) use ($currentMaterial) {
                    return $query->where('order', '>=', $currentMaterial->order);
                })
                ->orderBy('order')
                ->limit(3)
                ->pluck('id')
                ->toArray(),

            'High' => Material::where('is_active', true)
                ->when($currentMaterial, function ($query) use ($currentMaterial) {
                    return $query->where('order', '>', $currentMaterial->order);
                })
                ->orderBy('order')
                ->limit(3)
                ->pluck('id')
                ->toArray(),

            default => Material::where('is_active', true)
                ->orderBy('order')
                ->limit(3)
                ->pluck('id')
                ->toArray(),
        };
    }

    /**
     * Get recommendation summary for dashboard display.
     *
     * Returns label, color, icon, description, and action in Indonesian.
     */
    public function getCategoryInfo(string $category): array
    {
        return match ($category) {
            'Low' => [
                'label'            => 'Tingkat Rendah (Pemula)',
                'level_id'         => 'rendah',
                'color'            => 'danger',
                'icon'             => 'fas fa-seedling',
                'description'      => 'Ulangi materi dasar dan kerjakan remedial untuk memperkuat fondasi.',
                'action'           => 'Pelajari Materi Pemula',
                'next_step'        => 'Fokus pada pemahaman konsep dasar terlebih dahulu.',
                'badge_text'       => 'Perlu Perbaikan',
            ],
            'Medium' => [
                'label'            => 'Tingkat Sedang (Menengah)',
                'level_id'         => 'sedang',
                'color'            => 'warning',
                'icon'             => 'fas fa-chart-line',
                'description'      => 'Latihan lebih banyak soal untuk meningkatkan pemahaman ke level mahir.',
                'action'           => 'Lanjutkan Latihan Menengah',
                'next_step'        => 'Coba kerjakan lebih banyak latihan soal dan materi menengah.',
                'badge_text'       => 'Cukup Baik',
            ],
            'High' => [
                'label'            => 'Tingkat Tinggi (Mahir)',
                'level_id'         => 'tinggi',
                'color'            => 'success',
                'icon'             => 'fas fa-star',
                'description'      => 'Lanjutkan ke topik-topik lanjutan yang lebih menantang.',
                'action'           => 'Eksplorasi Materi Mahir',
                'next_step'        => 'Tantang dirimu dengan soal-soal tingkat lanjut dan materi mahir.',
                'badge_text'       => 'Sangat Baik',
            ],
            default => [
                'label'            => 'Belum Diklasifikasi',
                'level_id'         => null,
                'color'            => 'secondary',
                'icon'             => 'fas fa-question-circle',
                'description'      => 'Selesaikan kuis untuk mendapatkan klasifikasi kemampuan.',
                'action'           => 'Mulai Kuis',
                'next_step'        => 'Kerjakan kuis untuk sistem dapat menganalisis kemampuanmu.',
                'badge_text'       => 'N/A',
            ],
        };
    }

    /**
     * Get the three adaptive rule descriptions for display to users.
     */
    public function getAdaptiveRules(): array
    {
        return [
            'rendah' => [
                'condition'   => 'Level Rendah (Skor < 60)',
                'action'      => 'Tampilkan materi pemula + kuis remedial',
                'description' => 'Siswa mendapatkan materi dasar yang lebih mudah dipahami untuk membangun fondasi yang kuat.',
                'color'       => 'danger',
                'icon'        => 'fas fa-seedling',
            ],
            'sedang' => [
                'condition'   => 'Level Sedang (Skor 60-79)',
                'action'      => 'Tampilkan materi menengah + latihan tambahan',
                'description' => 'Siswa mendapatkan materi menengah dan soal latihan untuk memperkuat pemahaman.',
                'color'       => 'warning',
                'icon'        => 'fas fa-chart-line',
            ],
            'tinggi' => [
                'condition'   => 'Level Tinggi (Skor ≥ 80)',
                'action'      => 'Buka materi lanjutan + kuis tantangan',
                'description' => 'Siswa mendapatkan akses materi mahir dan soal-soal tantangan untuk pengembangan lebih jauh.',
                'color'       => 'success',
                'icon'        => 'fas fa-star',
            ],
        ];
    }
}
