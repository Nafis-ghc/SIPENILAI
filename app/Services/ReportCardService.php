<?php

namespace App\Services;

use App\Models\{
    Assessment,
    Attitude,
    ReportCard,
    Score,
    Semester,
    Student,
    Subject,
    Weight
};

class ReportCardService
{
    /**
     * Build live preview data for a student's report card in a given semester.
     */
    public function buildPreviewData(Student $student, ?Semester $semester = null): array
    {
        $student->loadMissing('school');
        $semester = $semester ?: Semester::active();

        $school   = $student->school;
        $kkm      = (float) ($school?->default_kkm ?? 70.0);
        $weights  = Weight::where('school_id', $student->school_id)
            ->pluck('weight', 'type')
            ->toArray();

        $calculator = new AssessmentCalculator($weights, $kkm);

        $subjects = Subject::where('school_id', $student->school_id)
            ->orderBy('name')
            ->get();

        $assessmentsQuery = Assessment::where('school_id', $student->school_id)
            ->where('class_name', $student->class_name);

        if ($semester) {
            $assessmentsQuery->where(function ($q) use ($semester) {
                $q->where('semester_id', $semester->id)
                  ->orWhereNull('semester_id');
            });
        }

        $assessments = $assessmentsQuery->get();
        $scoresByAssessment = Score::where('student_id', $student->id)
            ->whereIn('assessment_id', $assessments->pluck('id'))
            ->get()
            ->keyBy('assessment_id');

        $assessmentsBySubject = $assessments->groupBy('subject_id');

        $subjectRows = [];
        $finalSum = 0.0;
        $gradedSubjectCount = 0;

        foreach ($subjects as $subject) {
            $subjAssessments = $assessmentsBySubject->get($subject->id, collect());
            $rawScores = [];

            foreach ($subjAssessments as $a) {
                $sc = $scoresByAssessment->get($a->id);
                if ($sc !== null && $sc->score !== null && ($sc->status === null || $sc->status === Score::STATUS_GRADED)) {
                    $rawScores[$a->type][] = [
                        'score'     => (float) $sc->score,
                        'max_score' => (float) $a->max_score,
                    ];
                }
            }

            $calc = $calculator->calculate($rawScores);
            $hasScores = !empty($rawScores);

            if ($hasScores) {
                $finalSum += $calc['final'];
                $gradedSubjectCount++;
            }

            $subjectRows[] = [
                'subject_id'      => $subject->id,
                'code'            => $subject->code,
                'name'            => $subject->name,
                'has_scores'      => $hasScores,
                'averages'        => $calc['averages'],
                'final'           => $hasScores ? $calc['final'] : null,
                'predikat'        => $hasScores ? $calc['predikat'] : '-',
                'kkm'             => $kkm,
                'is_remedial'     => $hasScores ? $calc['is_remedial'] : false,
                'weight_coverage' => $calc['weight_coverage'],
            ];
        }

        $attitude = null;
        if ($semester) {
            $attitude = Attitude::where('student_id', $student->id)
                ->where('semester', $semester->name)
                ->first();
        }
        if (!$attitude) {
            $attitude = Attitude::where('student_id', $student->id)->latest()->first();
        }

        return [
            'student' => [
                'id'         => $student->id,
                'nis'        => $student->nis,
                'nisn'       => $student->nisn,
                'name'       => $student->name,
                'gender'     => $student->gender,
                'class_name' => $student->class_name,
            ],
            'school' => [
                'id'          => $school?->id,
                'name'        => $school?->name,
                'level'       => $school?->level,
                'address'     => $school?->address,
                'default_kkm' => $kkm,
            ],
            'semester' => [
                'id'            => $semester?->id,
                'name'          => $semester?->name ?? 'Ganjil',
                'academic_year' => $semester?->academicYear?->name ?? '-',
            ],
            'subjects' => $subjectRows,
            'overall_average' => $gradedSubjectCount > 0 ? round($finalSum / $gradedSubjectCount, 2) : 0.0,
            'attitude' => $attitude ? [
                'discipline'     => $attitude->discipline,
                'responsibility' => $attitude->responsibility,
                'honesty'        => $attitude->honesty,
                'cooperation'    => $attitude->cooperation,
                'note'           => $attitude->note,
            ] : null,
        ];
    }

    /**
     * Finalize a student's report card and store an immutable snapshot.
     */
    public function finalize(
        Student $student,
        Semester $semester,
        int $userId,
        ?string $homeroomNote = null
    ): ReportCard {
        $snapshot = $this->buildPreviewData($student, $semester);
        $snapshot['homeroom_note'] = $homeroomNote;

        $nextVersion = (int) ReportCard::where('student_id', $student->id)
            ->where('semester_id', $semester->id)
            ->max('version') + 1;

        $reportCard = ReportCard::create([
            'student_id'       => $student->id,
            'school_id'        => $student->school_id,
            'academic_year_id' => $semester->academic_year_id,
            'semester_id'      => $semester->id,
            'class_name'       => $student->class_name,
            'status'           => 'final',
            'version'          => $nextVersion,
            'homeroom_note'    => $homeroomNote,
            'finalized_by'     => $userId,
            'finalized_at'     => now(),
            'snapshot'         => $snapshot,
        ]);

        AuditLogger::log('report_card.finalized', $reportCard, null, [
            'student_id'  => $student->id,
            'semester_id' => $semester->id,
            'version'     => $nextVersion,
        ]);

        return $reportCard;
    }
}
