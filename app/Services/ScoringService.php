<?php

namespace App\Services;

use InvalidArgumentException;

class ScoringService
{
    // Kira purata setiap kategori
    public function categoryAverage($score1, $score2, $score3)
    {
        foreach ([$score1, $score2, $score3] as $score) {
            if (!is_int($score) || $score < 1 || $score > 5) {
                throw new InvalidArgumentException(
                    'Score must be between 1 and 5.'
                );
            }
        }

        return ($score1 + $score2 + $score3) / 3;
    }

    // Kira markah keseluruhan
    public function overallScore(array $averages)
    {
        if (count($averages) !== 5) {
            throw new InvalidArgumentException(
                'Five categories are required.'
            );
        }

        foreach ($averages as $average) {
            if (!is_numeric($average) || $average < 1 || $average > 5) {
                throw new InvalidArgumentException(
                    'Invalid category average.'
                );
            }
        }

        return round(array_sum($averages) / 5, 2);
    }

    // Tukar markah kepada percentage
    public function percentage($overallScore)
    {
        return round(($overallScore / 5) * 100, 2);
    }

    // Tentukan tahap prestasi
    public function performanceTier($overallScore)
    {
        if ($overallScore >= 4.50) {
            return 'Exemplary';
        } elseif ($overallScore >= 3.50) {
            return 'Good';
        } elseif ($overallScore >= 2.50) {
            return 'Satisfactory';
        } else {
            return 'Needs Improvement';
        }
    }
}