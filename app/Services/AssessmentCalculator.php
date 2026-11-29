<?php

namespace App\Services;

/**
 * AssessmentCalculator
 *
 * Core assessment engine for SIPENILAI:
 *
 *  - Normalises each raw score to 0-100 scale via (score / maxScore) * 100
 *  - Averages multiple scores of the same assessment type
 *  - Computes weighted final grade (sum of avgType * weight/100)
 *    but only across types that *have* entries (partial coverage is handled
 *    by rescaling to present weights only, so the result stays proportional)
 *  - Validates total weight sums (warns when ≠ 100)
 *  - Maps the final grade to an Indonesian predikat (A, B, C, D)
 *  - Flags students below the school's default_kkm as needing remedial
 */
class AssessmentCalculator
{
    /**
     * @param  array<string, float>  $weights   ['Tugas' => 15, 'Kuis' => 10, ...]
     * @param  float                 $defaultKkm  School-wide minimum mastery (0–100)
     */
    public function __construct(
        private readonly array $weights,
        private readonly float $defaultKkm = 70.0
    ) {}

    // -------------------------------------------------------------------------
    // Public API
    // -------------------------------------------------------------------------

    /**
     * Calculate result for a single student.
     *
     * @param  array<string, list<array{score: float, max_score: float}>>  $rawScores
     *         e.g. ['Tugas' => [['score'=>85, 'max_score'=>100], ...], ...]
     * @return array{
     *   averages: array<string, float>,
     *   final: float,
     *   predikat: string,
     *   is_remedial: bool,
     *   weight_coverage: float,
     *   weights_valid: bool
     * }
     */
    public function calculate(array $rawScores): array
    {
        $averages = $this->computeAverages($rawScores);
        $final    = $this->computeFinal($averages);

        return [
            'averages'        => $averages,
            'final'           => round($final, 2),
            'predikat'        => $this->predikat($final),
            'is_remedial'     => $final < $this->defaultKkm,
            'weight_coverage' => $this->computeCoverage($averages),
            'weights_valid'   => $this->validateWeights(),
        ];
    }

    /**
     * Validate that the configured weights sum to 100.
     */
    public function validateWeights(): bool
    {
        $total = array_sum(array_values($this->weights));
        return abs($total - 100.0) < 0.01;
    }

    /**
     * Map a numeric grade to an Indonesian predikat.
     *
     * ≥ 90  → A (Sangat Baik)
     * ≥ 80  → B (Baik)
     * ≥ 70  → C (Cukup)
     * < 70  → D (Perlu Bimbingan)
     */
    public function predikat(float $grade): string
    {
        return match (true) {
            $grade >= 90 => 'A',
            $grade >= 80 => 'B',
            $grade >= 70 => 'C',
            default      => 'D',
        };
    }

    /**
     * Percentage of the total weight that is covered by types with actual scores.
     */
    public function computeCoverage(array $averages): float
    {
        $covered = 0.0;
        foreach ($this->weights as $type => $w) {
            if (isset($averages[$type])) {
                $covered += (float) $w;
            }
        }
        $total = array_sum(array_values($this->weights));
        return $total > 0 ? round(($covered / $total) * 100, 1) : 0.0;
    }

    // -------------------------------------------------------------------------
    // Internal helpers
    // -------------------------------------------------------------------------

    /**
     * Normalise raw scores and average per assessment type.
     *
     * Each entry in $rawScores[$type] must have 'score' and 'max_score'.
     * Returns percentages in [0, 100].
     *
     * @return array<string, float>
     */
    private function computeAverages(array $rawScores): array
    {
        $averages = [];

        foreach ($rawScores as $type => $entries) {
            if (empty($entries)) {
                continue;
            }

            $normalised = array_map(function (array $entry): float {
                $max = (float) ($entry['max_score'] ?? 100);
                if ($max <= 0) {
                    return 0.0;
                }
                $pct = ((float) $entry['score'] / $max) * 100.0;
                return max(0.0, min(100.0, $pct));
            }, $entries);

            $averages[$type] = array_sum($normalised) / count($normalised);
        }

        return $averages;
    }

    /**
     * Compute weighted final grade, rescaling to covered weight so the
     * result remains proportional even when not all types have scores.
     */
    private function computeFinal(array $averages): float
    {
        $weightedSum  = 0.0;
        $coveredWeight = 0.0;

        foreach ($this->weights as $type => $w) {
            if (isset($averages[$type])) {
                $w = (float) $w;
                $weightedSum  += $averages[$type] * ($w / 100.0);
                $coveredWeight += $w;
            }
        }

        if ($coveredWeight <= 0) {
            return 0.0;
        }

        // Rescale: if only 60 % of weight types are covered, divide by 0.60
        // so the result represents a fair grade over the covered portion.
        return $weightedSum / ($coveredWeight / 100.0);
    }
}
