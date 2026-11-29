<?php

namespace App\Http\Controllers;

use App\Models\{Student, School, User, Assessment, AcademicYear, Semester, ClassGroup, StudentEnrollment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller {
    public function index(Request $r) {
        $u = auth()->user();
        $q = Student::with('school');

        if ($u->role === 'guru') {
            $classes = Assessment::where('teacher_id', $u->id)->pluck('class_name')->unique();
            $q->where('school_id', $u->school_id)->whereIn('class_name', $classes);
        } elseif ($u->school_id) {
            $q->where('school_id', $u->school_id);
        } elseif ($r->filled('school_id')) {
            $q->where('school_id', $r->school_id);
        }

        if ($r->filled('class_name')) {
            $q->where('class_name', $r->class_name);
        }

        $students = $q->orderBy('school_id')->orderBy('class_name')->orderBy('name')->paginate(12)->withQueryString();

        $schools = School::when($u->school_id, fn($sq) => $sq->where('id', $u->school_id))->get();
        $availableClasses = Student::when($u->school_id, fn($sq) => $sq->where('school_id', $u->school_id))
            ->when(!$u->school_id && $r->filled('school_id'), fn($sq) => $sq->where('school_id', $r->school_id))
            ->select('class_name')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        return view('students.index', compact('students', 'schools', 'availableClasses'));
    }

    private function authorizeManage(?Student $student = null): void {
        $u = auth()->user();
        if (!in_array($u->role, ['yayasan', 'kepala'])) {
            abort(403, 'Anda tidak memiliki izin mengelola data siswa.');
        }
        if ($student && $u->school_id && $student->school_id !== $u->school_id) {
            abort(403, 'Siswa ini bukan berasal dari sekolah Anda.');
        }
    }

    public function create() {
        $this->authorizeManage();
        $u = auth()->user();
        $schools = School::when($u->school_id, fn($q) => $q->where('id', $u->school_id))->get();
        return view('students.form', ['student' => new Student, 'schools' => $schools]);
    }

    public function store(Request $r) {
        $this->authorizeManage();
        $u = auth()->user();

        $d = $r->validate([
            'school_id' => 'required|exists:schools,id',
            'nis' => 'required|unique:students,nis',
            'nisn' => 'nullable',
            'name' => 'required',
            'gender' => 'nullable|in:L,P',
            'class_name' => 'required',
            'birth_place' => 'nullable',
            'birth_date' => 'nullable|date',
            'address' => 'nullable',
            'parent_name' => 'nullable',
        ]);

        if ($u->school_id && (int)$d['school_id'] !== (int)$u->school_id) {
            abort(403, 'Anda hanya dapat menambah siswa pada sekolah Anda.');
        }

        $s = Student::create($d);

        $activeYear = AcademicYear::active();
        $activeSemester = Semester::active();
        if ($activeYear && $activeSemester) {
            $classGroup = ClassGroup::where('school_id', $s->school_id)
                ->where('academic_year_id', $activeYear->id)
                ->where('name', $s->class_name)
                ->first();
            if ($classGroup) {
                StudentEnrollment::firstOrCreate([
                    'student_id' => $s->id,
                    'academic_year_id' => $activeYear->id,
                    'semester_id' => $activeSemester->id,
                ], [
                    'class_group_id' => $classGroup->id,
                    'status' => 'active',
                ]);
            }
        }

        User::create([
            'name' => $s->name,
            'username' => 'siswa' . $s->nis,
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'school_id' => $s->school_id,
            'student_id' => $s->id,
        ]);

        User::create([
            'name' => 'Wali ' . $s->name,
            'username' => 'wali' . $s->nis,
            'password' => Hash::make('wali123'),
            'role' => 'wali',
            'school_id' => $s->school_id,
            'parent_student_id' => $s->id,
        ]);

        return redirect()->route('students.index')->with('success', 'Siswa dan akun siswa/wali berhasil dibuat.');
    }

    public function edit(Student $student) {
        $this->authorizeManage($student);
        $u = auth()->user();
        $schools = School::when($u->school_id, fn($q) => $q->where('id', $u->school_id))->get();
        return view('students.form', compact('student', 'schools'));
    }

    public function update(Request $r, Student $student) {
        $this->authorizeManage($student);
        $u = auth()->user();

        $d = $r->validate([
            'school_id' => 'required|exists:schools,id',
            'nis' => 'required|unique:students,nis,' . $student->id,
            'nisn' => 'nullable',
            'name' => 'required',
            'gender' => 'nullable|in:L,P',
            'class_name' => 'required',
            'birth_place' => 'nullable',
            'birth_date' => 'nullable|date',
            'address' => 'nullable',
            'parent_name' => 'nullable',
        ]);

        if ($u->school_id && (int)$d['school_id'] !== (int)$u->school_id) {
            abort(403, 'Anda hanya dapat memindahkan siswa dalam lingkup sekolah Anda.');
        }

        $student->update($d);
        $student->user?->update(['name' => $student->name, 'school_id' => $student->school_id]);

        return redirect()->route('students.index')->with('success', 'Data siswa diperbarui.');
    }

    public function destroy(Student $student) {
        $this->authorizeManage($student);
        $student->delete();
        return back()->with('success', 'Data siswa dihapus.');
    }
}
