<?php

namespace App\Http\Controllers;

use App\Models\{School, Student, User, Assessment, ReportCard};

class MonitoringController extends Controller {
    public function index() {
        $schools = School::withCount(['students', 'subjects'])->get()->map(function ($s) {
            $s->assessments_count = Assessment::where('school_id', $s->id)->count();
            $s->locked_count      = Assessment::where('school_id', $s->id)->where('status', 'locked')->count();
            $s->reports_count     = ReportCard::where('school_id', $s->id)->count();
            return $s;
        });

        $summary = [
            'schools'     => School::count(),
            'students'    => Student::count(),
            'teachers'    => User::where('role', 'guru')->count(),
            'assessments' => Assessment::count(),
            'reports'     => ReportCard::count(),
        ];

        return view('monitoring.index', compact('schools', 'summary'));
    }
}
