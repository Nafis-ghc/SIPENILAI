<?php

namespace App\Http\Controllers;

use App\Models\{User, School, Subject};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller {
    public function index() {
        $u = auth()->user();
        $q = User::where('role', 'guru')->with(['school', 'subject']);

        if ($u->school_id) {
            $q->where('school_id', $u->school_id);
        }

        $teachers = $q->orderBy('name')->paginate(12);
        $subjects = Subject::when($u->school_id, fn($sq) => $sq->where('school_id', $u->school_id))->get();

        return view('teachers.index', compact('teachers', 'subjects'));
    }

    public function store(Request $r) {
        $u = auth()->user();

        // Only yayasan and kepala can add teachers
        if (!in_array($u->role, ['yayasan', 'kepala'], true)) {
            abort(403, 'Hanya Admin Yayasan atau Kepala Sekolah yang dapat menambahkan guru.');
        }

        $d = $r->validate([
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        if ($u->school_id && (int)$d['school_id'] !== (int)$u->school_id) {
            abort(403, 'Anda hanya dapat menambahkan guru untuk sekolah Anda.');
        }

        User::create($d + [
            'password' => Hash::make('guru123'),
            'role' => 'guru',
        ]);

        return back()->with('success', 'Guru berhasil ditambahkan dengan kata sandi default: guru123.');
    }
}
