<?php

namespace App\Services;

use App\Models\{
    Assessment,
    School,
    Score,
    Semester,
    Student,
    StudentEnrollment,
    TeacherAssignment,
    User,
    Weight
};

class DataAuditService
{
    /**
     * Run deterministic data completeness and consistency checks (read-only).
     *
     * @return array{
     *   summary: array{total_findings: int, high: int, medium: int, low: int, checked_at: string},
     *   findings: array<int, array{
     *     category: string,
     *     severity: string,
     *     title: string,
     *     description: string,
     *     action_url: string|null,
     *     action_label: string|null
     *   }>
     * }
     */
    public function run(User $user): array
    {
        $findings = [];
        $activeSemester = Semester::active();
        $schoolId = $user->school_id;

        // 1. Check weight totals per school (for kepala/yayasan)
        if (in_array($user->role, ['yayasan', 'kepala'], true)) {
            $schools = School::when($schoolId, fn($q) => $q->where('id', $schoolId))->get();
            $weightsBySchool = Weight::when($schoolId, fn($q) => $q->where('school_id', $schoolId))
                ->get()
                ->groupBy('school_id');

            foreach ($schools as $school) {
                $totalWeight = (float) ($weightsBySchool->get($school->id, collect())->sum('weight'));
                if (abs($totalWeight - 100.0) >= 0.01) {
                    $findings[] = [
                        'category'     => 'Bobot Nilai',
                        'severity'     => 'high',
                        'title'        => "Total bobot {$school->name} = {$totalWeight}% (seharusnya 100%)",
                        'description'  => 'Perhitungan nilai akhir di Gradebook dan Rapor dapat tidak akurat jika total bobot tidak sama dengan 100%.',
                        'action_url'   => route('weights.index'),
                        'action_label' => 'Perbaiki Bobot',
                    ];
                }
            }

            // 2. Check active students without active enrollment in active semester
            if ($activeSemester) {
                $enrolledIds = StudentEnrollment::where('semester_id', $activeSemester->id)
                    ->where('status', 'active')
                    ->pluck('student_id')
                    ->all();

                $missingEnrollmentCount = Student::when($schoolId, fn($q) => $q->where('school_id', $schoolId))
                    ->whereNotIn('id', $enrolledIds)
                    ->count();

                if ($missingEnrollmentCount > 0) {
                    $findings[] = [
                        'category'     => 'Roster & Enrollment',
                        'severity'     => 'medium',
                        'title'        => "{$missingEnrollmentCount} siswa belum memiliki enrollment aktif di semester {$activeSemester->name}",
                        'description'  => 'Siswa tanpa enrollment aktif tidak akan muncul otomatis pada roster kelas berbasis rombel.',
                        'action_url'   => route('students.index'),
                        'action_label' => 'Cek Data Siswa',
                    ];
                }
            }
        }

        // 3. Check assessments: roster completeness & score anomalies
        $assessments = Assessment::with(['subject', 'school'])
            ->when($user->role === 'guru', fn($q) => $q->where('teacher_id', $user->id))
            ->when($user->role !== 'guru' && $schoolId, fn($q) => $q->where('school_id', $schoolId))
            ->latest()
            ->limit(100)
            ->get();

        $assessmentIds = $assessments->pluck('id');
        $scoresByAssessment = Score::whereIn('assessment_id', $assessmentIds)
            ->get()
            ->groupBy('assessment_id');

        foreach ($assessments as $assessment) {
            $rosterCount = $this->countRosterStudents($assessment, $activeSemester);
            $scores = $scoresByAssessment->get($assessment->id, collect());

            $handledCount = $scores->filter(function ($sc) {
                $st = $sc->status ?? Score::STATUS_GRADED;
                return $st !== Score::STATUS_NOT_GRADED;
            })->count();

            $notGradedCount = max(0, $rosterCount - $handledCount);

            if ($rosterCount > 0 && $notGradedCount > 0) {
                $isSubmittedOrLocked = in_array($assessment->status, ['submitted', 'approved', 'locked'], true);
                $findings[] = [
                    'category'     => 'Kelengkapan Nilai',
                    'severity'     => $isSubmittedOrLocked ? 'high' : 'low',
                    'title'        => "{$assessment->title} ({$assessment->class_name}) — {$notGradedCount} dari {$rosterCount} siswa belum dinilai",
                    'description'  => $isSubmittedOrLocked
                        ? 'Penilaian sudah diajukan/disetujui/dikunci namun masih ada siswa belum memiliki nilai atau status khusus.'
                        : 'Masih terdapat siswa yang belum diberi nilai atau status kehadiran.',
                    'action_url'   => route('assessments.edit', $assessment),
                    'action_label' => 'Lengkapi Nilai',
                ];
            }

            // Score anomalies
            foreach ($scores as $sc) {
                $st = $sc->status ?? Score::STATUS_GRADED;
                if ($st === Score::STATUS_GRADED && $sc->score === null) {
                    $findings[] = [
                        'category'     => 'Anomali Nilai',
                        'severity'     => 'high',
                        'title'        => "Nilai kosong pada status 'Sudah Dinilai' ({$assessment->title})",
                        'description'  => "Student ID #{$sc->student_id} berstatus graded tetapi nilai angka NULL.",
                        'action_url'   => route('assessments.edit', $assessment),
                        'action_label' => 'Periksa Nilai',
                    ];
                } elseif ($st !== Score::STATUS_GRADED && $sc->score !== null) {
                    $findings[] = [
                        'category'     => 'Anomali Nilai',
                        'severity'     => 'medium',
                        'title'        => "Nilai angka terisi pada status '{$st}' ({$assessment->title})",
                        'description'  => "Student ID #{$sc->student_id} berstatus {$st} namun masih memiliki angka nilai ({$sc->score}).",
                        'action_url'   => route('assessments.edit', $assessment),
                        'action_label' => 'Periksa Nilai',
                    ];
                } elseif ($sc->score !== null && ($sc->score < 0 || $sc->score > (float) $assessment->max_score)) {
                    $findings[] = [
                        'category'     => 'Anomali Nilai',
                        'severity'     => 'high',
                        'title'        => "Nilai di luar rentang 0..{$assessment->max_score} ({$assessment->title})",
                        'description'  => "Student ID #{$sc->student_id} memiliki nilai {$sc->score}.",
                        'action_url'   => route('assessments.edit', $assessment),
                        'action_label' => 'Perbaiki Nilai',
                    ];
                }
            }
        }

        // 4. Check guru teacher_assignments coverage
        if ($user->role === 'guru') {
            $hasAssignment = TeacherAssignment::where('teacher_id', $user->id)
                ->where('is_active', true)
                ->exists();
            if (!$hasAssignment) {
                $findings[] = [
                    'category'     => 'Penugasan Guru',
                    'severity'     => 'medium',
                    'title'        => 'Akun Anda belum memiliki pemetaan penugasan mengajar aktif',
                    'description'  => 'Hubungi Kepala Sekolah atau Admin Unit agar rombel dan mata pelajaran Anda dipetakan di tabel penugasan.',
                    'action_url'   => route('dashboard'),
                    'action_label' => 'Ke Dashboard',
                ];
            }
        }

        $high = count(array_filter($findings, fn($f) => $f['severity'] === 'high'));
        $medium = count(array_filter($findings, fn($f) => $f['severity'] === 'medium'));
        $low = count(array_filter($findings, fn($f) => $f['severity'] === 'low'));

        return [
            'summary' => [
                'total_findings' => count($findings),
                'high'           => $high,
                'medium'         => $medium,
                'low'            => $low,
                'checked_at'     => now()->format('d/m/Y H:i:s'),
            ],
            'findings' => $findings,
        ];
    }

    private function countRosterStudents(Assessment $assessment, ?Semester $activeSemester): int
    {
        if ($assessment->class_group_id) {
            return StudentEnrollment::where('class_group_id', $assessment->class_group_id)
                ->where('status', 'active')
                ->when($assessment->semester_id ?? $activeSemester?->id, fn($q, $semId) => $q->where('semester_id', $semId))
                ->count();
        }

        return Student::where('school_id', $assessment->school_id)
            ->where('class_name', trim($assessment->class_name))
            ->count();
    }
}
