<?php

namespace App\Http\Controllers;

use App\Models\{Student, User, Assessment, School, ReportCard, AuditLog};

class DashboardController extends Controller {
    public function index() {
        $u = auth()->user();
        $schoolId = $u->school_id;

        if ($u->role === 'guru') {
            $classes = Assessment::where('teacher_id', $u->id)->pluck('class_name')->unique();
            $baseAss = Assessment::where('teacher_id', $u->id);
            $stats = [
                'schools'     => 1,
                'students'    => Student::where('school_id', $schoolId)->whereIn('class_name', $classes)->count(),
                'teachers'    => 1,
                'assessments' => (clone $baseAss)->count(),
                'reports'     => ReportCard::where('school_id', $schoolId)->whereIn('class_name', $classes)->count(),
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

        return view('dashboard.index', compact('u', 'stats', 'workflowCounts', 'recentLogs'));
    }
}
