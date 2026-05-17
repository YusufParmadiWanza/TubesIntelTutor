<?php

namespace Database\Seeders;

use App\Models\KnnTraining;
use Illuminate\Database\Seeder;

class KnnTrainingSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['score' => 90, 'wrong_answer_count' => 1, 'duration_seconds' => 300, 'category' => 'High', 'label' => 'Siswa A'],
            ['score' => 85, 'wrong_answer_count' => 2, 'duration_seconds' => 360, 'category' => 'High', 'label' => 'Siswa B'],
            ['score' => 80, 'wrong_answer_count' => 2, 'duration_seconds' => 420, 'category' => 'High', 'label' => 'Siswa C'],
            ['score' => 70, 'wrong_answer_count' => 3, 'duration_seconds' => 500, 'category' => 'Medium', 'label' => 'Siswa D'],
            ['score' => 65, 'wrong_answer_count' => 4, 'duration_seconds' => 560, 'category' => 'Medium', 'label' => 'Siswa E'],
            ['score' => 60, 'wrong_answer_count' => 4, 'duration_seconds' => 600, 'category' => 'Medium', 'label' => 'Siswa F'],
            ['score' => 50, 'wrong_answer_count' => 5, 'duration_seconds' => 700, 'category' => 'Low', 'label' => 'Siswa G'],
            ['score' => 40, 'wrong_answer_count' => 6, 'duration_seconds' => 850, 'category' => 'Low', 'label' => 'Siswa H'],
            ['score' => 30, 'wrong_answer_count' => 7, 'duration_seconds' => 950, 'category' => 'Low', 'label' => 'Siswa I'],
        ];

        foreach ($data as $item) {
            KnnTraining::create($item);
        }
    }
}
