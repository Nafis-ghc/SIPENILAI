<?php

namespace App\Http\Controllers;

use App\Models\{
    Student, User, Assessment, School, ReportCard, AuditLog,
    TeacherAssignment, StudentEnrollment, Semester
};

class DashboardController extends Controller {
    public function index() {
        $u = auth()->user();
        $schoolId = $u->school_id;
        $activeSemester = Semester::active();
        $assignments = collect();

        if ($u->role === 'guru') {
            $assignments = TeacherAssignment::with(['school', 'subject', 'classGroup.gradeLevel', 'academicYear', 'semester'])
                ->where('teacher_id', $u->id)
                ->where('is_active', true)
                ->when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
                ->orderBy('school_id')
                ->orderBy('class_group_id')
                ->get();

            $classGroupIds = $assignments->pluck('class_group_id')->unique()->filter();
            $classNames = $assignments->map(fn($a) => $a->classGroup?->name)->filter()->unique();

            // Hitung siswa terdaftar dari student_enrollments pada rombel yang ditugaskan
            $enrolledStudentIds = $classGroupIds->isNotEmpty()
                ? StudentEnrollment::whereIn('class_group_id', $classGroupIds)
                    ->where('status', 'active')
                    ->when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
                    ->pluck('student_id')
                    ->unique()
                : collect();

            // Precompute jumlah siswa per class_group_id & jumlah assessment per (subject_id|class_name)
            $studentCountByGroup = $classGroupIds->isNotEmpty()
                ? StudentEnrollment::whereIn('class_group_id', $classGroupIds)
                    ->where('status', 'active')
                    ->when($activeSemester, fn($q) => $q->where('semester_id', $activeSemester->id))
                    ->selectRaw('class_group_id, count(distinct student_id) as total')
                    ->groupBy('class_group_id')
                    ->pluck('total', 'class_group_id')
                : collect();

            $assessmentCounts = Assessment::where('teacher_id', $u->id)
                ->selectRaw('subject_id, class_name, count(*) as total')
                ->groupBy('subject_id', 'class_name')
                ->get()
                ->mapWithKeys(fn($r) => [$r->subject_id . '|' . strtolower(trim($r->class_name)) => (int) $r->total]);

            foreach ($assignments as $assignment) {
                $cgName = $assignment->classGroup?->name ?? '';
                $assignment->student_count = (int) ($studentCountByGroup[$assignment->class_group_id] ?? 0);
                $assignment->assessment_count = (int) ($assessmentCounts[$assignment->subject_id . '|' . strtolower(trim($cgName))] ?? 0);
            }

            $baseAss = Assessment::where('teacher_id', $u->id);
            if ($classNames->isEmpty()) {
                $classNames = (clone $baseAss)->pluck('class_name')->unique();
            }

            $studentCount = $enrolledStudentIds->isNotEmpty()
                ? $enrolledStudentIds->count()
                : Student::where('school_id', $schoolId)->whereIn('class_name', $classNames)->count();

            $stats = [
                'schools'     => max(1, $assignments->pluck('school_id')->unique()->count()),
                'students'    => $studentCount,
                'teachers'    => 1,
                'assessments' => (clone $baseAss)->count(),
                'reports'     => ReportCard::where('school_id', $schoolId)->whereIn('class_name', $classNames)->count(),
            ];
            $workflowCounts = [
                'draft'     => (clone $baseAss)->where('status', 'draft')->count(),
                'submitted' => (clone $baseAss)->where('status', 'submitted')->count(),
                'approved'  => (clone $baseAss)->where('status', 'approved')->count(),
                'locked'    => (clone $baseAss)->where('status', 'locked')->count(),
            ];
        } else {
            $baseAss = Assessment::when($schoolId, fn($q) => $q->where('school_id', $schoolId));
            $stats = [
                'schools'     => School::count(),
                'students'    => $schoolId ? Student::where('school_id', $schoolId)->count() : Student::count(),
                'teachers'    => $schoolId ? User::where('school_id', $schoolId)->where('role', 'guru')->count() : User::where('role', 'guru')->count(),
                'assessments' => (clone $baseAss)->count(),
                'reports'     => ReportCard::when($schoolId, fn($q) => $q->where('school_id', $schoolId))->count(),
            ];
            $workflowCounts = [
                'draft'     => (clone $baseAss)->where('status', 'draft')->count(),
                'submitted' => (clone $baseAss)->where('status', 'submitted')->count(),
                'approved'  => (clone $baseAss)->where('status', 'approved')->count(),
                'locked'    => (clone $baseAss)->where('status', 'locked')->count(),
            ];
        }

        $recentLogs = AuditLog::with('user')->latest()->limit(6)->get();

        return view('dashboard.index', compact('u', 'stats', 'workflowCounts', 'recentLogs', 'assignments', 'activeSemester'));
    }
}
