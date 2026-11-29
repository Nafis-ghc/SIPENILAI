<?php

namespace App\Http\Controllers;

use App\Models\{Student, Score, Assessment, School, Semester, ReportCard};
use App\Services\ReportCardService;
use Illuminate\Http\Request;

class ReportController extends Controller {
    public function index(Request $r) {
        $u = auth()->user();
        $schoolId = $u->school_id ?: $r->input('school_id');
        $activeSemester = Semester::active();

        $q = Student::with('school');

        if ($u->role === 'guru') {
            $classes = Assessment::where('teacher_id', $u->id)->pluck('class_name')->unique();
            $q->where('school_id', $u->school_id)->whereIn('class_name', $classes);
        } elseif ($schoolId) {
            $q->where('school_id', $schoolId);
        }

        if ($r->filled('class_name')) {
            $q->where('class_name', $r->class_name);
        }

        $students = $q->orderBy('school_id')->orderBy('class_name')->orderBy('name')->paginate(12)->withQueryString();

        $latestReports = collect();
        if ($activeSemester) {
            $latestReports = ReportCard::where('semester_id', $activeSemester->id)
                ->whereIn('student_id', $students->pluck('id'))
                ->orderByDesc('version')
                ->get()
                ->groupBy('student_id')
                ->map(fn($items) => $items->first());
        }

        $schools = School::when($u->school_id, fn($sq) => $sq->where('id', $u->school_id))->get();
        $availableClasses = Student::when($schoolId, fn($sq) => $sq->where('school_id', $schoolId))
            ->select('class_name')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        return view('reports.index', compact('students', 'schools', 'availableClasses', 'latestReports', 'activeSemester'));
    }

    public function show(Student $student, Request $r, ReportCardService $service) {
        $this->authorizeStudentAccess($student);

        $activeSemester = Semester::active();
        $versions = $activeSemester
            ? ReportCard::with('finalizer')
                ->where('student_id', $student->id)
                ->where('semester_id', $activeSemester->id)
                ->orderByDesc('version')
                ->get()
            : collect();

        $selectedReport = null;
        if ($r->filled('version')) {
            $selectedReport = $versions->firstWhere('version', (int) $r->input('version'));
        } elseif (!$r->boolean('preview')) {
            $selectedReport = $versions->first();
        }

        $data = $selectedReport
            ? $selectedReport->snapshot
            : $service->buildPreviewData($student, $activeSemester);

        return view('reports.show', compact('student', 'data', 'selectedReport', 'versions', 'activeSemester'));
    }

    public function finalize(Student $student, Request $r, ReportCardService $service) {
        $u = auth()->user();
        if (!in_array($u->role, ['kepala', 'yayasan'])) {
            abort(403, 'Hanya Kepala Sekolah atau Yayasan yang dapat memfinalisasi rapor.');
        }
        if ($u->school_id && $student->school_id !== $u->school_id) {
            abort(403, 'Siswa ini tidak berada di sekolah Anda.');
        }

        $semester = Semester::active();
        if (!$semester) {
            return back()->with('error', 'Tidak ada semester aktif.');
        }

        $note = $r->input('homeroom_note');
        $reportCard = $service->finalize($student, $semester, $u->id, $note);

        return redirect()->route('reports.show', [$student, 'version' => $reportCard->version])
            ->with('success', "Rapor siswa berhasil difinalisasi (Versi {$reportCard->version}).");
    }

    public function csv() {
        $u = auth()->user();

        if ($u->role === 'guru') {
            $ass = Assessment::where('teacher_id', $u->id)->get();
            $classes = $ass->pluck('class_name')->unique();
            $students = Student::where('school_id', $u->school_id)
                ->whereIn('class_name', $classes)
                ->get();
        } else {
            $students = Student::when($u->school_id, fn($q) => $q->where('school_id', $u->school_id))->get();
            $ass = Assessment::when($u->school_id, fn($q) => $q->where('school_id', $u->school_id))->get();
        }

        $filename = 'laporan-nilai-' . date('YmdHis') . '.csv';

        return response()->streamDownload(function () use ($students, $ass) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['NIS', 'Nama', 'Kelas', 'Tugas', 'Kuis', 'Ulangan', 'PTS', 'PAS/SAS', 'Praktik', 'Proyek', 'Portofolio']);

            $assessmentIds = $ass->pluck('id');

            foreach ($students as $s) {
                $scores = Score::where('student_id', $s->id)
                    ->whereIn('assessment_id', $assessmentIds)
                    ->with('assessment')
                    ->get();

                $g = [];
                foreach ($scores as $sc) {
                    $g[$sc->assessment->type][] = $sc->score;
                }

                $row = [$s->nis, $s->name, $s->class_name];
                foreach (['Tugas', 'Kuis', 'Ulangan', 'PTS', 'PAS/SAS', 'Praktik', 'Proyek', 'Portofolio'] as $t) {
                    $row[] = !empty($g[$t]) ? round(array_sum($g[$t]) / count($g[$t]), 2) : '';
                }

                fputcsv($out, $row);
            }

            fclose($out);
        }, $filename);
    }

    private function authorizeStudentAccess(Student $student): void {
        $u = auth()->user();
        if ($u->school_id && $student->school_id !== $u->school_id) {
            abort(403, 'Siswa ini tidak berada di sekolah Anda.');
        }
        if ($u->role === 'guru') {
            $classes = Assessment::where('teacher_id', $u->id)->pluck('class_name')->unique();
            if (!$classes->contains($student->class_name)) {
                abort(403, 'Anda tidak mengajar di kelas siswa ini.');
            }
        }
    }
}
