<?php

namespace App\Http\Controllers;

use App\Models\{PeriodLock, Semester, School, AuditLog};
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class PeriodLockController extends Controller {

    public function index() {
        $u = auth()->user();
        if (!in_array($u->role, ['kepala', 'yayasan'])) {
            abort(403);
        }

        $locks = PeriodLock::with(['school', 'semester.academicYear', 'locker'])
            ->when($u->school_id, fn($q) => $q->where('school_id', $u->school_id))
            ->latest()
            ->get();

        $semesters = Semester::with('academicYear')->orderBy('id', 'desc')->get();
        $schools   = School::when($u->school_id, fn($q) => $q->where('id', $u->school_id))->get();

        // Active audit log entries
        $recentAudit = AuditLog::with('user')
            ->when($u->school_id, function ($q) use ($u) {
                // Filter to assessments owned by this school via auditable_id
                $q->where('auditable_type', 'App\Models\Assessment')
                  ->whereIn('auditable_id', \App\Models\Assessment::where('school_id', $u->school_id)->pluck('id'));
            })
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return view('period_locks.index', compact('locks', 'semesters', 'schools', 'recentAudit'));
    }

    public function store(Request $r) {
        $u = auth()->user();
        if (!in_array($u->role, ['kepala', 'yayasan'])) {
            abort(403);
        }

        $d = $r->validate([
            'school_id'   => 'required|exists:schools,id',
            'semester_id' => 'required|exists:semesters,id',
            'note'        => 'nullable|string|max:500',
        ]);

        if ($u->school_id && (int)$d['school_id'] !== (int)$u->school_id) {
            abort(403, 'Anda hanya dapat mengunci periode sekolah Anda sendiri.');
        }

        $lock = PeriodLock::updateOrCreate(
            ['school_id' => $d['school_id'], 'semester_id' => $d['semester_id']],
            ['locked_by' => $u->id, 'locked_at' => now(), 'note' => $d['note'] ?? null]
        );

        // Auto-lock all approved assessments for this school+semester
        $locked = \App\Models\Assessment::where('school_id', $d['school_id'])
            ->where('semester_id', $d['semester_id'])
            ->whereIn('status', ['draft', 'submitted', 'approved'])
            ->get();

        foreach ($locked as $a) {
            $old = $a->status;
            $a->update(['status' => 'locked', 'locked_by' => $u->id, 'locked_at' => now()]);
            AuditLogger::log('assessment.period_locked', $a, ['status' => $old], ['status' => 'locked']);
        }

        AuditLogger::log('period.locked', $lock, null, [
            'school_id' => $d['school_id'], 'semester_id' => $d['semester_id'],
        ]);

        return back()->with('success', "Periode dikunci. {$locked->count()} penilaian otomatis dikunci.");
    }

    public function destroy(PeriodLock $periodLock) {
        $u = auth()->user();
        if (!in_array($u->role, ['kepala', 'yayasan'])) {
            abort(403);
        }
        if ($u->school_id && $periodLock->school_id !== $u->school_id) {
            abort(403);
        }

        AuditLogger::log('period.unlocked', $periodLock, $periodLock->toArray(), null);
        $periodLock->delete();

        return back()->with('success', 'Kunci periode berhasil dibuka.');
    }
}
