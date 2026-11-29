<?php

namespace App\Http\Controllers;

use App\Models\{Student, Assessment, Score, Weight, School};
use App\Services\AssessmentCalculator;
use Illuminate\Http\Request;

class GradebookController extends Controller {

    public function index(Request $r) {
        $u        = auth()->user();
        $schoolId = $u->school_id ?: $r->input('school_id');

        // ── Load assessments ────────────────────────────────────────────────
        if ($u->role === 'guru') {
            $assessments = Assessment::where('teacher_id', $u->id)->get();
            $classes     = $assessments->pluck('class_name')->unique();
            $students    = Student::with('school')
                ->where('school_id', $u->school_id)
                ->whereIn('class_name', $classes)
                ->when($r->filled('class_name'), fn($q) => $q->where('class_name', $r->class_name))
                ->orderBy('class_name')->orderBy('name')->get();
        } else {
            $assessments = Assessment::when($schoolId, fn($q) => $q->where('school_id', $schoolId))->get();
            $students    = Student::with('school')
                ->when($schoolId, fn($q) => $q->where('school_id', $schoolId))
                ->when($r->filled('class_name'), fn($q) => $q->where('class_name', $r->class_name))
                ->orderBy('school_id')->orderBy('class_name')->orderBy('name')->get();
        }

        // ── Load weights & school KKM ────────────────────────────────────────
        // Weights keyed by school_id so we can resolve correct KKM per student.
        $weightsBySchool = Weight::when($schoolId, fn($q) => $q->where('school_id', $schoolId))
            ->get()
            ->groupBy('school_id');

        $schoolKkm = School::when($schoolId, fn($q) => $q->where('id', $schoolId))
            ->pluck('default_kkm', 'id');

        // ── Build rows ───────────────────────────────────────────────────────
        $assessmentIds = $assessments->pluck('id');

        // Pre-fetch all relevant scores to avoid N+1
        $allScores = Score::with('assessment')
            ->whereIn('assessment_id', $assessmentIds)
            ->get()
            ->groupBy('student_id');

        // Build a map of assessments: id => assessment (for max_score lookup)
        $assessmentMap = $assessments->keyBy('id');

        $rows = [];
        foreach ($students as $s) {
            $sid        = $s->id;
            $schoolWeightRows = $weightsBySchool->get($s->school_id, collect());
            $weightsArr = $schoolWeightRows->pluck('weight', 'type')->toArray();
            $kkm        = (float) ($schoolKkm->get($s->school_id) ?? 70.0);

            $calculator = new AssessmentCalculator($weightsArr, $kkm);

            // Group raw scores by assessment type (hanya nilai valid berstatus graded & non-null)
            $rawScores = [];
            foreach ($allScores->get($sid, collect()) as $sc) {
                if ($sc->score === null || ($sc->status !== null && $sc->status !== Score::STATUS_GRADED)) {
                    continue;
                }
                $a = $assessmentMap->get($sc->assessment_id);
                if (!$a) continue;
                $rawScores[$a->type][] = [
                    'score'     => (float) $sc->score,
                    'max_score' => (float) $a->max_score,
                ];
            }

            $result = $calculator->calculate($rawScores);

            $rows[] = [
                'student'         => $s,
                'averages'        => $result['averages'],
                'final'           => $result['final'],
                'predikat'        => $result['predikat'],
                'is_remedial'     => $result['is_remedial'],
                'weight_coverage' => $result['weight_coverage'],
                'weights_valid'   => $result['weights_valid'],
                'kkm'             => $kkm,
            ];
        }

        // ── View data ────────────────────────────────────────────────────────
        // For the header we show the weights of whichever school is filtered
        // (or the first school's weights for yayasan with no filter).
        $displayWeights = $weightsBySchool->first()?->pluck('weight', 'type') ?? collect();
        $weightsValid   = abs($displayWeights->sum() - 100) < 0.01;

        $schools         = School::when($u->school_id, fn($q) => $q->where('id', $u->school_id))->get();
        $availableClasses = Student::when($schoolId, fn($q) => $q->where('school_id', $schoolId))
            ->select('class_name')->distinct()->orderBy('class_name')->pluck('class_name');

        return view('grades.index', compact(
            'rows', 'displayWeights', 'weightsValid', 'schools', 'availableClasses'
        ));
    }
}
