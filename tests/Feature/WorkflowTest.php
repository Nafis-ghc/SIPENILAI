<?php

namespace Tests\Feature;

use App\Models\{Assessment, School, Semester, AcademicYear, User, Student};
use App\Services\AuditLogger;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class WorkflowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh');
        (new DatabaseSeeder())->run();
    }

    // ── Status transition: draft → submitted → approved → locked ─────────────

    public function test_guru_can_submit_own_draft_assessment(): void
    {
        $guru       = User::where('username', 'guru_mtk')->firstOrFail();
        $assessment = Assessment::where('teacher_id', $guru->id)->firstOrFail();

        $this->assertSame('draft', $assessment->status);

        $this->actingAs($guru)
            ->post(route('assessments.submit', $assessment))
            ->assertRedirect();

        $this->assertSame('submitted', $assessment->fresh()->status);
        $this->assertNotNull($assessment->fresh()->submitted_at);
    }

    public function test_guru_cannot_submit_another_teachers_assessment(): void
    {
        $guruMtk     = User::where('username', 'guru_mtk')->firstOrFail();
        $guruInggris = User::where('username', 'guru_inggris')->firstOrFail();
        $assessment  = Assessment::where('teacher_id', $guruInggris->id)->firstOrFail();

        $this->actingAs($guruMtk)
            ->post(route('assessments.submit', $assessment))
            ->assertStatus(403);
    }

    public function test_kepala_can_approve_submitted_assessment(): void
    {
        $guru       = User::where('username', 'guru_mtk')->firstOrFail();
        $kepala     = User::where('username', 'kepala')->firstOrFail();
        $assessment = Assessment::where('teacher_id', $guru->id)->firstOrFail();

        // First submit
        $assessment->update(['status' => 'submitted', 'submitted_by' => $guru->id, 'submitted_at' => now()]);

        $this->actingAs($kepala)
            ->post(route('assessments.approve', $assessment))
            ->assertRedirect();

        $this->assertSame('approved', $assessment->fresh()->status);
        $this->assertNotNull($assessment->fresh()->approved_at);
    }

    public function test_guru_cannot_approve_assessment(): void
    {
        $guru       = User::where('username', 'guru_mtk')->firstOrFail();
        $assessment = Assessment::where('teacher_id', $guru->id)->firstOrFail();
        $assessment->update(['status' => 'submitted']);

        $this->actingAs($guru)
            ->post(route('assessments.approve', $assessment))
            ->assertStatus(403);
    }

    public function test_kepala_can_lock_approved_assessment(): void
    {
        $kepala     = User::where('username', 'kepala')->firstOrFail();
        $assessment = Assessment::where('school_id', $kepala->school_id)->firstOrFail();
        $assessment->update(['status' => 'approved', 'approved_by' => $kepala->id, 'approved_at' => now()]);

        $this->actingAs($kepala)
            ->post(route('assessments.lock', $assessment))
            ->assertRedirect();

        $this->assertSame('locked', $assessment->fresh()->status);
        $this->assertNotNull($assessment->fresh()->locked_at);
    }

    public function test_locked_assessment_cannot_accept_score_updates(): void
    {
        $guru       = User::where('username', 'guru_mtk')->firstOrFail();
        $assessment = Assessment::where('teacher_id', $guru->id)->firstOrFail();
        $assessment->update(['status' => 'locked']);
        $student    = Student::where('school_id', $guru->school_id)
            ->where('class_name', $assessment->class_name)->firstOrFail();

        $this->actingAs($guru)
            ->post(route('assessments.scores', $assessment), [
                'scores' => [$student->id => 95],
            ])
            ->assertStatus(403);
    }

    public function test_kepala_can_reopen_locked_assessment(): void
    {
        $kepala     = User::where('username', 'kepala')->firstOrFail();
        $assessment = Assessment::where('school_id', $kepala->school_id)->firstOrFail();
        $assessment->update(['status' => 'locked', 'locked_by' => $kepala->id, 'locked_at' => now()]);

        $this->actingAs($kepala)
            ->post(route('assessments.reopen', $assessment))
            ->assertRedirect();

        $this->assertSame('draft', $assessment->fresh()->status);
        $this->assertNull($assessment->fresh()->locked_at);
    }

    // ── Audit log ─────────────────────────────────────────────────────────────

    public function test_audit_log_is_recorded_on_score_update(): void
    {
        $guru       = User::where('username', 'guru_mtk')->firstOrFail();
        $assessment = Assessment::where('teacher_id', $guru->id)->firstOrFail();
        $student    = Student::where('school_id', $guru->school_id)
            ->where('class_name', $assessment->class_name)->firstOrFail();

        $this->actingAs($guru)->post(route('assessments.scores', $assessment), [
            'scores' => [$student->id => 88],
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action'         => 'score.updated',
            'auditable_type' => \App\Models\Assessment::class,
            'auditable_id'   => $assessment->id,
        ]);
    }

    public function test_audit_log_is_recorded_on_submission(): void
    {
        $guru       = User::where('username', 'guru_mtk')->firstOrFail();
        $assessment = Assessment::where('teacher_id', $guru->id)->firstOrFail();

        $this->actingAs($guru)->post(route('assessments.submit', $assessment));

        $this->assertDatabaseHas('audit_logs', [
            'action'      => 'assessment.submitted',
            'auditable_id' => $assessment->id,
        ]);
    }

    // ── Status helper methods ─────────────────────────────────────────────────

    public function test_assessment_status_helpers_return_correct_values(): void
    {
        $a = new Assessment(['status' => 'draft']);
        $this->assertTrue($a->isDraft());
        $this->assertFalse($a->isLocked());
        $this->assertTrue($a->isEditable());
        $this->assertSame('Draft', $a->statusLabel());
        $this->assertSame('secondary', $a->statusBadgeColor());

        $a->status = 'locked';
        $this->assertTrue($a->isLocked());
        $this->assertFalse($a->isEditable());
        $this->assertSame('Dikunci', $a->statusLabel());
        $this->assertSame('dark', $a->statusBadgeColor());
    }

    // ── Period lock ───────────────────────────────────────────────────────────

    public function test_period_lock_auto_locks_all_semester_assessments(): void
    {
        $kepala   = User::where('username', 'kepala')->firstOrFail();
        $semester = Semester::where('is_active', true)->firstOrFail();
        $school   = School::find($kepala->school_id);

        // Ensure some assessments exist for this school+semester
        $assessmentCount = Assessment::where('school_id', $school->id)
            ->where('semester_id', $semester->id)
            ->count();

        $this->actingAs($kepala)->post(route('period_locks.store'), [
            'school_id'   => $school->id,
            'semester_id' => $semester->id,
            'note'        => 'Test lock',
        ])->assertRedirect();

        $this->assertDatabaseHas('period_locks', [
            'school_id'   => $school->id,
            'semester_id' => $semester->id,
        ]);

        // All assessments for this school+semester should now be locked
        $stillOpen = Assessment::where('school_id', $school->id)
            ->where('semester_id', $semester->id)
            ->where('status', '!=', 'locked')
            ->count();

        $this->assertSame(0, $stillOpen);
    }
}
