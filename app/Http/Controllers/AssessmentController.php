<?php

namespace App\Http\Controllers;

use App\Models\{
    Assessment, Subject, Student, Score,
    AcademicYear, Semester, ClassGroup, StudentEnrollment, TeacherAssignment
};
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller {
    public function index() {
        $u = auth()->user();
        $q = Assessment::with(['subject', 'teacher', 'school'])->withCount([
            'scores',
            'scores as graded_scores_count' => fn($sq) => $sq->where('status', Score::STATUS_GRADED)->whereNotNull('score'),
        ])->latest();

        if ($u->role === 'guru') {
            $q->where('teacher_id', $u->id);
        } elseif ($u->school_id) {
            $q->where('school_id', $u->school_id);
        }

        $assessments = $q->paginate(12);

        // Precompute total students per school + class for progress tracking
        $schoolId = $u->school_id;
        $classStudentCounts = Student::when($schoolId, fn($sq) => $sq->where('school_id', $schoolId))
            ->select('school_id', 'class_name', DB::raw('count(*) as total'))
            ->groupBy('school_id', 'class_name')
            ->get()
            ->mapWithKeys(fn($r) => [
                $r->school_id . '|' . strtolower(trim($r->class_name)) => (int) $r->total
            ]);

        return view('assessments.index', compact('assessments', 'classStudentCounts'));
    }

    public function create(Request $r) {
        $u = auth()->user();
        $schoolId = $u->school_id;
        $activeSemester = Semester::active();

        if ($u->role === 'guru') {
            $assignments = TeacherAssignment::with(['subject.school', 'classGroup'])
                ->where('teacher_id', $u->id)
                ->where('is_active', true)
                ->when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
                ->get();

            if ($assignments->isNotEmpty()) {
                $subjectIds = $assignments->pluck('subject_id')->unique();
                $subjects = Subject::with('school')->whereIn('id', $subjectIds)->orderBy('name')->get();
                $classesBySchool = $assignments->groupBy('school_id')
                    ->map(fn($items) => $items->map(fn($a) => $a->classGroup?->name)->filter()->unique()->sort()->values());
            } else {
                $subjects = $u->subject_id
                    ? Subject::with('school')->where('id', $u->subject_id)->get()
                    : Subject::with('school')->when($schoolId, fn($q) => $q->where('school_id', $schoolId))->orderBy('name')->get();
                $classesBySchool = Student::when($schoolId, fn($q) => $q->where('school_id', $schoolId))
                    ->select('school_id', 'class_name')->distinct()->orderBy('class_name')->get()
                    ->groupBy('school_id')->map(fn($items) => $items->pluck('class_name')->values());
            }
        } else {
            $subjects = Subject::with('school')
                ->when($schoolId, fn($q) => $q->where('school_id', $schoolId))
                ->orderBy('school_id')
                ->orderBy('name')
                ->get();

            $classesBySchool = Student::when($schoolId, fn($q) => $q->where('school_id', $schoolId))
                ->select('school_id', 'class_name')
                ->distinct()
                ->orderBy('class_name')
                ->get()
                ->groupBy('school_id')
                ->map(fn($items) => $items->pluck('class_name')->values());
        }

        $selectedSubjectId = $r->query('subject_id', $u->subject_id);
        $selectedClassName = $r->query('class_name');

        return view('assessments.form', compact('subjects', 'classesBySchool', 'selectedSubjectId', 'selectedClassName'));
    }

    public function store(Request $r) {
        $u = auth()->user();

        $d = $r->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title'      => 'required|string|max:255',
            'type'       => 'required|in:Tugas,Kuis,Ulangan,PTS,PAS/SAS,Praktik,Proyek,Portofolio',
            'category'   => 'required|in:Formatif,Sumatif',
            'class_name' => 'required|string|max:100',
            'date'       => 'required|date',
            'max_score'  => 'required|numeric|min:1|max:1000',
        ]);

        $subject = Subject::findOrFail($d['subject_id']);

        if ($u->school_id && $subject->school_id !== $u->school_id) {
            abort(403, 'Mata pelajaran tidak sesuai dengan sekolah Anda.');
        }

        if ($u->role === 'guru') {
            $hasAssignment = TeacherAssignment::where('teacher_id', $u->id)
                ->where('is_active', true)
                ->where('subject_id', $subject->id)
                ->exists();

            if (!$hasAssignment && $u->subject_id && $subject->id !== $u->subject_id) {
                abort(403, 'Anda hanya dapat membuat penilaian untuk mata pelajaran yang Anda ampu.');
            }
        }

        $d['class_name'] = trim($d['class_name']);

        $teacherId = ($u->role === 'guru') ? $u->id : ($r->input('teacher_id') ?: $u->id);
        $activeYear = AcademicYear::active();
        $activeSemester = Semester::active();
        $classGroup = $activeYear
            ? ClassGroup::where('school_id', $subject->school_id)
                ->where('academic_year_id', $activeYear->id)
                ->where('name', $d['class_name'])
                ->first()
            : null;

        $a = Assessment::create($d + [
            'school_id'        => $subject->school_id,
            'academic_year_id' => $activeYear?->id,
            'semester_id'      => $activeSemester?->id,
            'class_group_id'   => $classGroup?->id,
            'teacher_id'       => $teacherId,
        ]);

        return redirect()->route('assessments.edit', $a)->with('success', 'Penilaian berhasil dibuat. Silakan masukkan nilai siswa.');
    }

    public function edit(Assessment $assessment) {
        $u = auth()->user();

        if ($u->role === 'guru' && $assessment->teacher_id !== $u->id) {
            abort(403, 'Anda tidak memiliki akses ke penilaian ini.');
        }

        if ($u->school_id && $assessment->school_id !== $u->school_id) {
            abort(403, 'Penilaian ini tidak berada di sekolah Anda.');
        }

        $assessment->load(['subject', 'teacher', 'school', 'classGroup']);

        // Resolve class_group_id if not yet linked on older records
        $classGroupId = $assessment->class_group_id;
        if (!$classGroupId) {
            $activeYear = AcademicYear::active();
            $matchedGroup = ClassGroup::where('school_id', $assessment->school_id)
                ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
                ->where('name', trim($assessment->class_name))
                ->first();
            $classGroupId = $matchedGroup?->id;
        }

        // Primary roster: LEFT JOIN from student_enrollments -> students -> scores
        $students = collect();
        if ($classGroupId) {
            $students = StudentEnrollment::query()
                ->join('students', 'students.id', '=', 'student_enrollments.student_id')
                ->leftJoin('scores', function ($join) use ($assessment) {
                    $join->on('scores.student_id', '=', 'students.id')
                        ->where('scores.assessment_id', '=', $assessment->id);
                })
                ->where('student_enrollments.class_group_id', $classGroupId)
                ->where('student_enrollments.status', 'active')
                ->when($assessment->semester_id, fn($q) => $q->where('student_enrollments.semester_id', $assessment->semester_id))
                ->select([
                    'students.*',
                    'scores.id as score_id',
                    'scores.score as score_value',
                    'scores.status as score_status',
                    'scores.attendance_status as score_attendance_status',
                    'scores.note as score_note',
                ])
                ->orderBy('students.name')
                ->get();
        }

        // Fallback compatibility: if no enrollment matched (e.g. legacy class without class_group)
        if ($students->isEmpty()) {
            $className = trim($assessment->class_name);
            $lower = strtolower($className);
            $withoutPrefix = trim(preg_replace('/^kelas\s+/i', '', $lower));
            $withPrefix = 'kelas ' . $withoutPrefix;

            $students = Student::query()
                ->leftJoin('scores', function ($join) use ($assessment) {
                    $join->on('scores.student_id', '=', 'students.id')
                        ->where('scores.assessment_id', '=', $assessment->id);
                })
                ->where('students.school_id', $assessment->school_id)
                ->where(function ($q) use ($className, $lower, $withoutPrefix, $withPrefix) {
                    $q->where('students.class_name', $className)
                      ->orWhereRaw('LOWER(TRIM(students.class_name)) IN (?, ?, ?)', [$lower, $withoutPrefix, $withPrefix]);
                })
                ->select([
                    'students.*',
                    'scores.id as score_id',
                    'scores.score as score_value',
                    'scores.status as score_status',
                    'scores.attendance_status as score_attendance_status',
                    'scores.note as score_note',
                ])
                ->orderBy('students.name')
                ->get();
        }

        // Keep $scores map for backward compatibility with existing views/helpers
        $scores = $students->filter(fn($s) => $s->score_value !== null)
            ->pluck('score_value', 'id');

        $totalStudents = $students->count();
        $gradedStudents = $students->filter(function ($s) {
            $st = $s->score_status ?? ($s->score_value !== null ? Score::STATUS_GRADED : Score::STATUS_NOT_GRADED);
            return $st === Score::STATUS_GRADED && $s->score_value !== null;
        });
        $gradedCount = $gradedStudents->count();
        $notGradedCount = $totalStudents - $gradedCount;
        $avgScore = $gradedCount > 0 ? round($gradedStudents->avg('score_value'), 2) : null;

        return view('assessments.score', compact(
            'assessment', 'students', 'scores', 'totalStudents', 'gradedCount', 'notGradedCount', 'avgScore'
        ));
    }

    public function updateScores(Request $r, Assessment $assessment) {
        $u = auth()->user();

        if ($u->role === 'guru' && $assessment->teacher_id !== $u->id) {
            abort(403, 'Anda tidak memiliki akses ke penilaian ini.');
        }

        if ($u->school_id && $assessment->school_id !== $u->school_id) {
            abort(403, 'Penilaian ini tidak berada di sekolah Anda.');
        }

        if ($assessment->isLocked()) {
            abort(403, 'Penilaian ini sudah dikunci. Nilai tidak dapat diubah.');
        }

        $vals     = $r->input('scores', []);
        $statuses = $r->input('statuses', []);
        $notes    = $r->input('notes', []);

        $studentIds = array_unique(array_merge(array_keys($vals), array_keys($statuses), array_keys($notes)));

        $updatedCount = 0;
        $statusOnlyCount = 0;
        $deletedCount = 0;
        $auditChanges = [];

        DB::transaction(function () use (
            $assessment, $studentIds, $vals, $statuses, $notes,
            &$updatedCount, &$statusOnlyCount, &$deletedCount, &$auditChanges
        ) {
            foreach ($studentIds as $sid) {
                $rawVal = $vals[$sid] ?? null;
                $strVal = trim((string) $rawVal);
                $reqStatus = $statuses[$sid] ?? null;
                $note = isset($notes[$sid]) ? trim((string) $notes[$sid]) : null;
                $note = $note === '' ? null : $note;

                if ($reqStatus && !in_array($reqStatus, Score::STATUSES, true)) {
                    $reqStatus = Score::STATUS_NOT_GRADED;
                }

                $existing = Score::where('assessment_id', $assessment->id)
                    ->where('student_id', $sid)->first();
                $oldVal = $existing?->score;
                $oldStatus = $existing?->status;

                $nonNumericStatuses = [
                    Score::STATUS_ABSENT,
                    Score::STATUS_EXCUSED,
                    Score::STATUS_MAKEUP_REQUIRED,
                    Score::STATUS_NOT_APPLICABLE,
                ];

                // Case 1: Explicit non-numeric status (absent, excused, makeup_required, not_applicable)
                if ($reqStatus && in_array($reqStatus, $nonNumericStatuses, true)) {
                    $attendanceStatus = match ($reqStatus) {
                        Score::STATUS_ABSENT  => 'absent',
                        Score::STATUS_EXCUSED => 'excused',
                        default               => 'present',
                    };

                    Score::updateOrCreate(
                        ['assessment_id' => $assessment->id, 'student_id' => $sid],
                        [
                            'score'             => null,
                            'status'            => $reqStatus,
                            'attendance_status' => $attendanceStatus,
                            'note'              => $note,
                        ]
                    );

                    if ($oldVal !== null || $oldStatus !== $reqStatus) {
                        $auditChanges[$sid] = [
                            'old' => ['score' => $oldVal, 'status' => $oldStatus],
                            'new' => ['score' => null, 'status' => $reqStatus],
                        ];
                    }
                    $statusOnlyCount++;
                    continue;
                }

                // Case 2: Numeric score provided -> graded
                if ($rawVal !== null && $strVal !== '') {
                    $numeric    = (float) str_replace(',', '.', $strVal);
                    $finalScore = min((float) $assessment->max_score, max(0, $numeric));

                    Score::updateOrCreate(
                        ['assessment_id' => $assessment->id, 'student_id' => $sid],
                        [
                            'score'             => $finalScore,
                            'status'            => Score::STATUS_GRADED,
                            'attendance_status' => 'present',
                            'note'              => $note,
                        ]
                    );

                    if ($oldVal !== $finalScore || $oldStatus !== Score::STATUS_GRADED) {
                        $auditChanges[$sid] = ['old' => $oldVal, 'new' => $finalScore];
                    }
                    $updatedCount++;
                    continue;
                }

                // Case 3: Empty numeric score & status is not_graded / graded / null -> remove or keep not_graded if note exists
                if ($note !== null) {
                    Score::updateOrCreate(
                        ['assessment_id' => $assessment->id, 'student_id' => $sid],
                        [
                            'score'             => null,
                            'status'            => Score::STATUS_NOT_GRADED,
                            'attendance_status' => null,
                            'note'              => $note,
                        ]
                    );
                } else {
                    $deleted = Score::where('assessment_id', $assessment->id)
                        ->where('student_id', $sid)->delete();
                    if ($deleted) {
                        $auditChanges[$sid] = ['old' => $oldVal ?? $oldStatus ?? 'set', 'new' => null];
                        $deletedCount++;
                    }
                }
            }
        });

        if (!empty($auditChanges)) {
            AuditLogger::log('score.updated', $assessment, null, $auditChanges);
        }

        $msg = "Nilai berhasil disimpan: {$updatedCount} nilai tercatat";
        if ($statusOnlyCount > 0) {
            $msg .= ", {$statusOnlyCount} status khusus tercatat";
        }
        if ($deletedCount > 0) {
            $msg .= ", {$deletedCount} nilai dikosongkan";
        }

        return back()->with('success', $msg . '.');
    }

    // ── Workflow transitions ──────────────────────────────────────────────────

    public function submit(Assessment $assessment) {
        $u = auth()->user();
        $this->authorizeAssessment($u, $assessment);

        if (!$assessment->isDraft()) {
            return back()->with('error', 'Hanya penilaian berstatus Draft yang dapat diajukan.');
        }

        $old = $assessment->status;
        $assessment->update([
            'status'       => 'submitted',
            'submitted_by' => $u->id,
            'submitted_at' => now(),
        ]);
        AuditLogger::log('assessment.submitted', $assessment, ['status' => $old], ['status' => 'submitted']);

        return back()->with('success', 'Penilaian berhasil diajukan untuk persetujuan.');
    }

    public function approve(Assessment $assessment) {
        $u = auth()->user();
        if (!in_array($u->role, ['kepala', 'yayasan'])) {
            abort(403, 'Hanya Kepala Sekolah atau Yayasan yang dapat menyetujui penilaian.');
        }
        if ($u->school_id && $assessment->school_id !== $u->school_id) {
            abort(403, 'Penilaian ini tidak berada di sekolah Anda.');
        }
        if (!$assessment->isSubmitted()) {
            return back()->with('error', 'Hanya penilaian berstatus Diajukan yang dapat disetujui.');
        }

        $old = $assessment->status;
        $assessment->update([
            'status'      => 'approved',
            'approved_by' => $u->id,
            'approved_at' => now(),
        ]);
        AuditLogger::log('assessment.approved', $assessment, ['status' => $old], ['status' => 'approved']);

        return back()->with('success', 'Penilaian disetujui.');
    }

    public function lock(Assessment $assessment) {
        $u = auth()->user();
        if (!in_array($u->role, ['kepala', 'yayasan'])) {
            abort(403, 'Hanya Kepala Sekolah atau Yayasan yang dapat mengunci penilaian.');
        }
        if ($u->school_id && $assessment->school_id !== $u->school_id) {
            abort(403, 'Penilaian ini tidak berada di sekolah Anda.');
        }
        if (!$assessment->isApproved()) {
            return back()->with('error', 'Hanya penilaian berstatus Disetujui yang dapat dikunci.');
        }

        $old = $assessment->status;
        $assessment->update([
            'status'    => 'locked',
            'locked_by' => $u->id,
            'locked_at' => now(),
        ]);
        AuditLogger::log('assessment.locked', $assessment, ['status' => $old], ['status' => 'locked']);

        return back()->with('success', 'Penilaian berhasil dikunci.');
    }

    public function reopen(Assessment $assessment) {
        $u = auth()->user();
        if (!in_array($u->role, ['kepala', 'yayasan'])) {
            abort(403, 'Hanya Kepala Sekolah atau Yayasan yang dapat membuka kembali penilaian.');
        }
        if ($u->school_id && $assessment->school_id !== $u->school_id) {
            abort(403, 'Penilaian ini tidak berada di sekolah Anda.');
        }
        if (!in_array($assessment->status, ['submitted', 'approved', 'locked'])) {
            return back()->with('error', 'Penilaian tidak dapat dibuka kembali.');
        }

        $old = $assessment->status;
        $assessment->update([
            'status'       => 'draft',
            'submitted_by' => null,
            'submitted_at' => null,
            'approved_by'  => null,
            'approved_at'  => null,
            'locked_by'    => null,
            'locked_at'    => null,
        ]);
        AuditLogger::log('assessment.reopened', $assessment, ['status' => $old], ['status' => 'draft']);

        return back()->with('success', 'Penilaian dibuka kembali ke Draft.');
    }

    private function authorizeAssessment($u, Assessment $assessment): void {
        if ($u->role === 'guru' && $assessment->teacher_id !== $u->id) {
            abort(403, 'Anda tidak memiliki akses ke penilaian ini.');
        }
        if ($u->school_id && $assessment->school_id !== $u->school_id) {
            abort(403, 'Penilaian ini tidak berada di sekolah Anda.');
        }
    }

    public function destroy(Assessment $assessment) {
        $u = auth()->user();
        $this->authorizeAssessment($u, $assessment);

        if ($assessment->isLocked()) {
            abort(403, 'Penilaian yang sudah dikunci tidak dapat dihapus.');
        }

        AuditLogger::log('assessment.deleted', $assessment, $assessment->toArray(), null);
        $assessment->delete();

        return back()->with('success', 'Penilaian berhasil dihapus.');
    }
}
