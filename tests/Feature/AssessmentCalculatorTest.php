<?php

namespace Tests\Feature;

use App\Services\AssessmentCalculator;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for AssessmentCalculator.
 *
 * These tests run without the full Laravel app (pure unit tests),
 * so they are very fast and can be used as regression guard.
 */
class AssessmentCalculatorTest extends TestCase
{
    private array $standardWeights = [
        'Tugas'      => 15,
        'Kuis'       => 10,
        'Ulangan'    => 15,
        'PTS'        => 15,
        'PAS/SAS'    => 25,
        'Praktik'    => 5,
        'Proyek'     => 5,
        'Portofolio' => 10,
    ];

    // -------------------------------------------------------------------------
    // Weight validation
    // -------------------------------------------------------------------------

    public function test_standard_weights_sum_to_100(): void
    {
        $calc = new AssessmentCalculator($this->standardWeights);
        $this->assertTrue($calc->validateWeights());
    }

    public function test_weights_not_summing_to_100_are_invalid(): void
    {
        $calc = new AssessmentCalculator(['Tugas' => 50, 'Kuis' => 30]);
        $this->assertFalse($calc->validateWeights());
    }

    // -------------------------------------------------------------------------
    // Score normalisation
    // -------------------------------------------------------------------------

    public function test_score_normalises_correctly_with_max_50(): void
    {
        $calc = new AssessmentCalculator(['Tugas' => 100], 70.0);
        // 40 out of 50 = 80 %
        $result = $calc->calculate([
            'Tugas' => [['score' => 40, 'max_score' => 50]],
        ]);
        $this->assertEqualsWithDelta(80.0, $result['final'], 0.01);
    }

    public function test_score_above_max_is_capped_at_100(): void
    {
        $calc = new AssessmentCalculator(['Tugas' => 100], 70.0);
        $result = $calc->calculate([
            'Tugas' => [['score' => 110, 'max_score' => 100]],
        ]);
        $this->assertEqualsWithDelta(100.0, $result['final'], 0.01);
    }

    public function test_zero_score_gives_zero_final(): void
    {
        $calc = new AssessmentCalculator(['Tugas' => 100], 70.0);
        $result = $calc->calculate([
            'Tugas' => [['score' => 0, 'max_score' => 100]],
        ]);
        $this->assertEqualsWithDelta(0.0, $result['final'], 0.01);
    }

    // -------------------------------------------------------------------------
    // Multiple scores average per type
    // -------------------------------------------------------------------------

    public function test_multiple_scores_of_same_type_are_averaged(): void
    {
        // Two tugas scores: 80/100 and 60/100 → avg = 70 → final = 70
        $calc = new AssessmentCalculator(['Tugas' => 100], 70.0);
        $result = $calc->calculate([
            'Tugas' => [
                ['score' => 80, 'max_score' => 100],
                ['score' => 60, 'max_score' => 100],
            ],
        ]);
        $this->assertEqualsWithDelta(70.0, $result['final'], 0.01);
    }

    // -------------------------------------------------------------------------
    // Weighted final
    // -------------------------------------------------------------------------

    public function test_weighted_final_with_two_types(): void
    {
        // Tugas 60% + Kuis 40%
        $calc = new AssessmentCalculator(['Tugas' => 60, 'Kuis' => 40], 70.0);
        // Tugas: 80/100 → 80. Kuis: 90/100 → 90.
        // Weighted = (80 × 0.6 + 90 × 0.4) / 1.0 = 84.0
        $result = $calc->calculate([
            'Tugas' => [['score' => 80, 'max_score' => 100]],
            'Kuis'  => [['score' => 90, 'max_score' => 100]],
        ]);
        $this->assertEqualsWithDelta(84.0, $result['final'], 0.01);
    }

    public function test_partial_coverage_rescales_proportionally(): void
    {
        // Only Tugas (15) covered out of Tugas+Kuis (25 total).
        // Score 80, so final should still be 80 (rescaled to covered weight).
        $calc = new AssessmentCalculator(['Tugas' => 15, 'Kuis' => 10], 70.0);
        $result = $calc->calculate([
            'Tugas' => [['score' => 80, 'max_score' => 100]],
        ]);
        $this->assertEqualsWithDelta(80.0, $result['final'], 0.01);
        $this->assertEqualsWithDelta(60.0, $result['weight_coverage'], 0.1); // 15/25 = 60%
    }

    public function test_no_scores_gives_zero_final(): void
    {
        $calc = new AssessmentCalculator($this->standardWeights);
        $result = $calc->calculate([]);
        $this->assertEqualsWithDelta(0.0, $result['final'], 0.01);
    }

    // -------------------------------------------------------------------------
    // Predikat
    // -------------------------------------------------------------------------

    public function test_predikat_A_at_90_and_above(): void
    {
        $calc = new AssessmentCalculator($this->standardWeights);
        $this->assertSame('A', $calc->predikat(90.0));
        $this->assertSame('A', $calc->predikat(100.0));
        $this->assertSame('A', $calc->predikat(95.5));
    }

    public function test_predikat_B_between_80_and_89(): void
    {
        $calc = new AssessmentCalculator($this->standardWeights);
        $this->assertSame('B', $calc->predikat(80.0));
        $this->assertSame('B', $calc->predikat(89.9));
    }

    public function test_predikat_C_between_70_and_79(): void
    {
        $calc = new AssessmentCalculator($this->standardWeights);
        $this->assertSame('C', $calc->predikat(70.0));
        $this->assertSame('C', $calc->predikat(79.9));
    }

    public function test_predikat_D_below_70(): void
    {
        $calc = new AssessmentCalculator($this->standardWeights);
        $this->assertSame('D', $calc->predikat(0.0));
        $this->assertSame('D', $calc->predikat(69.9));
    }

    // -------------------------------------------------------------------------
    // Remedial flag
    // -------------------------------------------------------------------------

    public function test_student_below_kkm_is_remedial(): void
    {
        $calc = new AssessmentCalculator(['Tugas' => 100], 75.0);
        $result = $calc->calculate([
            'Tugas' => [['score' => 70, 'max_score' => 100]],
        ]);
        $this->assertTrue($result['is_remedial']);
    }

    public function test_student_at_kkm_is_not_remedial(): void
    {
        $calc = new AssessmentCalculator(['Tugas' => 100], 75.0);
        $result = $calc->calculate([
            'Tugas' => [['score' => 75, 'max_score' => 100]],
        ]);
        $this->assertFalse($result['is_remedial']);
    }

    public function test_student_above_kkm_is_not_remedial(): void
    {
        $calc = new AssessmentCalculator(['Tugas' => 100], 75.0);
        $result = $calc->calculate([
            'Tugas' => [['score' => 90, 'max_score' => 100]],
        ]);
        $this->assertFalse($result['is_remedial']);
    }

    // -------------------------------------------------------------------------
    // Result shape
    // -------------------------------------------------------------------------

    public function test_result_contains_all_expected_keys(): void
    {
        $calc = new AssessmentCalculator(['Tugas' => 100]);
        $result = $calc->calculate(['Tugas' => [['score' => 85, 'max_score' => 100]]]);
        $this->assertArrayHasKey('averages', $result);
        $this->assertArrayHasKey('final', $result);
        $this->assertArrayHasKey('predikat', $result);
        $this->assertArrayHasKey('is_remedial', $result);
        $this->assertArrayHasKey('weight_coverage', $result);
        $this->assertArrayHasKey('weights_valid', $result);
    }
}
