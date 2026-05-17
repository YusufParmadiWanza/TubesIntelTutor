<?php

namespace App\Services;

use App\Models\KnnTraining;

/**
 * KNNService - K-Nearest Neighbors Classification Service
 *
 * Classifies a student's quiz performance into Low, Medium, or High category
 * using the K-Nearest Neighbors algorithm with Euclidean Distance and
 * Min-Max Normalization.
 *
 * INPUT:  score (0-100), wrong_answer_count (int), duration_seconds (int)
 * OUTPUT: 'Low' | 'Medium' | 'High'
 * K = 3
 */
class KNNService
{
    /**
     * Number of nearest neighbors to consider.
     */
    private int $k = 3;

    /**
     * Classify a student quiz attempt using KNN.
     *
     * @param  float  $score             The quiz score (0-100)
     * @param  int    $wrongAnswerCount  Number of wrong answers
     * @param  int    $durationSeconds   Time taken in seconds
     * @return string 'Low', 'Medium', or 'High'
     */
    public function classify(float $score, int $wrongAnswerCount, int $durationSeconds): string
    {
        // 1. Fetch all training data from database
        $trainingData = KnnTraining::all()->toArray();

        if (empty($trainingData)) {
            return 'Medium'; // fallback if no training data
        }

        // 2. Build the new data point
        $newPoint = [
            'score'              => $score,
            'wrong_answer_count' => $wrongAnswerCount,
            'duration_seconds'   => $durationSeconds,
        ];

        // 3. Get min/max for normalization (from training data + new point combined)
        $allScores     = array_column($trainingData, 'score');
        $allWrongs     = array_column($trainingData, 'wrong_answer_count');
        $allDurations  = array_column($trainingData, 'duration_seconds');

        $allScores[]    = $score;
        $allWrongs[]    = $wrongAnswerCount;
        $allDurations[] = $durationSeconds;

        $minMax = [
            'score' => [
                'min' => min($allScores),
                'max' => max($allScores),
            ],
            'wrong_answer_count' => [
                'min' => min($allWrongs),
                'max' => max($allWrongs),
            ],
            'duration_seconds' => [
                'min' => min($allDurations),
                'max' => max($allDurations),
            ],
        ];

        // 4. Normalize the new point
        $normalizedNewPoint = $this->normalize($newPoint, $minMax);

        // 5. Calculate Euclidean distance to each training sample
        $distances = [];

        foreach ($trainingData as $train) {
            $normalizedTrain = $this->normalize([
                'score'              => $train['score'],
                'wrong_answer_count' => $train['wrong_answer_count'],
                'duration_seconds'   => $train['duration_seconds'],
            ], $minMax);

            $distance = $this->euclideanDistance($normalizedNewPoint, $normalizedTrain);

            $distances[] = [
                'category' => $train['category'],
                'distance' => $distance,
            ];
        }

        // 6. Sort by distance (ascending) and take K nearest neighbors
        usort($distances, fn($a, $b) => $a['distance'] <=> $b['distance']);
        $kNearest = array_slice($distances, 0, $this->k);

        // 7. Majority voting among K neighbors
        $votes = ['Low' => 0, 'Medium' => 0, 'High' => 0];
        foreach ($kNearest as $neighbor) {
            $votes[$neighbor['category']]++;
        }

        // Return category with most votes
        arsort($votes);
        return array_key_first($votes);
    }

    /**
     * Get detailed KNN computation steps for display purposes.
     *
     * @return array Detailed steps with distances and neighbors
     */
    public function classifyWithDetails(float $score, int $wrongAnswerCount, int $durationSeconds): array
    {
        $trainingData = KnnTraining::all()->toArray();

        if (empty($trainingData)) {
            return ['category' => 'Medium', 'details' => []];
        }

        $newPoint = [
            'score'              => $score,
            'wrong_answer_count' => $wrongAnswerCount,
            'duration_seconds'   => $durationSeconds,
        ];

        $allScores     = array_column($trainingData, 'score');
        $allWrongs     = array_column($trainingData, 'wrong_answer_count');
        $allDurations  = array_column($trainingData, 'duration_seconds');

        $allScores[]    = $score;
        $allWrongs[]    = $wrongAnswerCount;
        $allDurations[] = $durationSeconds;

        $minMax = [
            'score' => [
                'min' => min($allScores),
                'max' => max($allScores),
            ],
            'wrong_answer_count' => [
                'min' => min($allWrongs),
                'max' => max($allWrongs),
            ],
            'duration_seconds' => [
                'min' => min($allDurations),
                'max' => max($allDurations),
            ],
        ];

        $normalizedNewPoint = $this->normalize($newPoint, $minMax);

        $distances = [];
        foreach ($trainingData as $train) {
            $normalizedTrain = $this->normalize([
                'score'              => $train['score'],
                'wrong_answer_count' => $train['wrong_answer_count'],
                'duration_seconds'   => $train['duration_seconds'],
            ], $minMax);

            $distance = $this->euclideanDistance($normalizedNewPoint, $normalizedTrain);

            $distances[] = [
                'id'                    => $train['id'],
                'score'                 => $train['score'],
                'wrong_answer_count'    => $train['wrong_answer_count'],
                'duration_seconds'      => $train['duration_seconds'],
                'category'              => $train['category'],
                'norm_score'            => round($normalizedTrain['score'], 4),
                'norm_wrong'            => round($normalizedTrain['wrong_answer_count'], 4),
                'norm_duration'         => round($normalizedTrain['duration_seconds'], 4),
                'distance'              => round($distance, 4),
            ];
        }

        usort($distances, fn($a, $b) => $a['distance'] <=> $b['distance']);
        $kNearest = array_slice($distances, 0, $this->k);

        $votes = ['Low' => 0, 'Medium' => 0, 'High' => 0];
        foreach ($kNearest as $neighbor) {
            $votes[$neighbor['category']]++;
        }

        arsort($votes);
        $category = array_key_first($votes);

        return [
            'category'           => $category,
            'votes'              => $votes,
            'k_nearest'          => $kNearest,
            'all_distances'      => $distances,
            'normalized_input'   => $normalizedNewPoint,
            'minmax'             => $minMax,
            'input'              => $newPoint,
        ];
    }

    /**
     * Normalize a data point using Min-Max normalization.
     *
     * Formula: (x - min) / (max - min)
     * If max == min, return 0 to avoid division by zero.
     */
    private function normalize(array $point, array $minMax): array
    {
        $normalized = [];

        foreach ($point as $key => $value) {
            $min = $minMax[$key]['min'];
            $max = $minMax[$key]['max'];

            if ($max - $min == 0) {
                $normalized[$key] = 0;
            } else {
                $normalized[$key] = ($value - $min) / ($max - $min);
            }
        }

        return $normalized;
    }

    /**
     * Calculate Euclidean distance between two normalized data points.
     *
     * Formula: sqrt( sum((a_i - b_i)^2) )
     */
    private function euclideanDistance(array $pointA, array $pointB): float
    {
        $sumSquares = 0;

        foreach ($pointA as $key => $value) {
            $diff = $value - ($pointB[$key] ?? 0);
            $sumSquares += $diff * $diff;
        }

        return sqrt($sumSquares);
    }
}
