<?php

namespace App\Http\Controllers;

use App\Models\{Student, Attitude, Assessment};
use Illuminate\Http\Request;

class AttitudeController extends Controller {
    public function index() {
        $u = auth()->user();

        if ($u->role === 'guru') {
            $classes = Assessment::where('teacher_id', $u->id)->pluck('class_name')->unique();
            $students = Student::where('school_id', $u->school_id)
                ->whereIn('class_name', $classes)
                ->orderBy('name')
                ->get();

            $attitudes = Attitude::where('teacher_id', $u->id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');
        } else {
            $students = Student::when($u->school_id, fn($q) => $q->where('school_id', $u->school_id))
                ->orderBy('name')
                ->get();

            $attitudes = Attitude::whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');
        }

        return view('attitudes.index', compact('students', 'attitudes'));
    }

    public function store(Request $r) {
        $d = $r->validate([
            'student_id' => 'required|exists:students,id',
            'semester' => 'required|string',
            'discipline' => 'required|integer|min:1|max:4',
            'responsibility' => 'required|integer|min:1|max:4',
            'honesty' => 'required|integer|min:1|max:4',
            'cooperation' => 'required|integer|min:1|max:4',
            'note' => 'nullable|string',
        ]);

        Attitude::updateOrCreate(
            [
                'student_id' => $d['student_id'],
                'semester' => $d['semester'],
            ],
            $d + ['teacher_id' => auth()->id()]
        );

        return back()->with('success', 'Sikap/karakter siswa berhasil tersimpan.');
    }
}
