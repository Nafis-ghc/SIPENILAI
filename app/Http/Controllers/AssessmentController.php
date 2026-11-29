<?php

namespace App\Http\Controllers;

use App\Models\{Assessment, Subject, Student, Score, AcademicYear, Semester, ClassGroup};
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller {
    public function index() {
        $u = auth()->user();
        $q = Assessment::with(['subject', 'teacher', 'school'])->withCount('scores')->latest();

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

    public function create() {
        $u = auth()->user();
        $schoolId = $u->school_id;

        if ($u->role === 'guru' && $u->subject_id) {
            $subjects = Subject::with('school')->where('id', $u->subject_id)->get();
        } else {
            $subjects = Subject::with('school')
                ->when($schoolId, fn($q) => $q->where('school_id', $schoolId))
                ->orderBy('school_id')
                ->orderBy('name')
                ->get();
        }

        $classesBySchool = Student::when($schoolId, fn($q) => $q->where('school_id', $schoolId))
            ->select('school_id', 'class_name')
            ->distinct()
            ->orderBy('class_name')
            ->get()
            ->groupBy('school_id')
            ->map(fn($items) => $items->pluck('class_name')->values());

        return view('assessments.form', compact('subjects', 'classesBySchool'));
    }

    public function store(Request $r) {
        $u = auth()->user();

        $d = $r->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:Tugas,Kuis,Ulangan,PTS,PAS/SAS,Praktik,Proyek,Portofolio',
            'category' => 'required|in:Formatif,Sumatif',
            'class_name' => 'required|string|max:100',
            'date' => 'required|date',
            'max_score' => 'required|numeric|min:1|max:1000',
        ]);

        $subject = Subject::findOrFail($d['subject_id']);

        if ($u->school_id && $subject->school_id !== $u->school_id) {
            abort(403, 'Mata pelajaran tidak sesuai dengan sekolah Anda.');
        }

        if ($u->role === 'guru' && $u->subject_id && $subject->id !== $u->subject_id) {
            abort(403, 'Anda hanya dapat membuat penilaian untuk mata pelajaran yang Anda ampu.');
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
            'school_id' => $subject->school_id,
            'academic_year_id' => $activeYear?->id,
            'semester_id' => $activeSemester?->id,
            'class_group_id' => $classGroup?->id,
            'teacher_id' => $teacherId,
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

        $assessment->load(['subject', 'teacher', 'school']);

        $className = trim($assessment->class_name);
        $lower = strtolower($className);
        $withoutPrefix = trim(preg_replace('/^kelas\s+/i', '', $lower));
        $withPrefix = 'kelas ' . $withoutPrefix;

        $students = Student::where('school_id', $assessment->school_id)
            ->where(function ($q) use ($className, $lower, $withoutPrefix, $withPrefix) {
                $q->where('class_name', $className)
                  ->orWhereRaw('LOWER(TRIM(class_name)) IN (?, ?, ?)', [$lower, $withoutPrefix, $withPrefix]);
            })
            ->orderBy('name')
            ->get();

        $scores = Score::where('assessment_id', $assessment->id)->pluck('score', 'student_id');

        $totalStudents = $students->count();
        $gradedCount = $scores->count();
        $avgScore = $gradedCount > 0 ? round($scores->avg(), 2) : 0;

        return view('assessments.score', compact('assessment', 'students', 'scores', 'totalStudents', 'gradedCount', 'avgScore'));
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

        $vals = $r->input('scores', []);
        $updatedCount = 0;
        $deletedCount = 0;
        $auditChanges = [];

        DB::transaction(function () use ($assessment, $vals, &$updatedCount, &$deletedCount, &$auditChanges) {
            foreach ($vals as $sid => $rawVal) {
                $strVal = trim((string)$rawVal);

                if ($rawVal !== null && $strVal !== '') {
                    $numeric    = (float) str_replace(',', '.', $strVal);
                    $finalScore = min((float)$assessment->max_score, max(0, $numeric));

                    $existing = Score::where('assessment_id', $assessment->id)
                        ->where('student_id', $sid)->first();
                    $oldVal = $existing?->score;

                    Score::updateOrCreate(
                        ['assessment_id' => $assessment->id, 'student_id' => $sid],
                        ['score' => $finalScore]
                    );

                    if ($oldVal !== $finalScore) {
                        $auditChanges[$sid] = ['old' => $oldVal, 'new' => $finalScore];
                    }
                    $updatedCount++;
                } else {
                    $deleted = Score::where('assessment_id', $assessment->id)
                        ->where('student_id', $sid)->delete();
                    if ($deleted) {
                        $auditChanges[$sid] = ['old' => 'set', 'new' => null];
                        $deletedCount++;
                    }
                }
            }
        });

        if (!empty($auditChanges)) {
            AuditLogger::log('score.updated', $assessment, null, $auditChanges);
        }

        $msg = "Nilai berhasil disimpan: {$updatedCount} nilai tercatat";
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
