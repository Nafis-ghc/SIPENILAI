<?php

namespace Tests\Feature;

use App\Models\{ReportCard, School, Score, Semester, Student, User};
use App\Services\ReportCardService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ReportCardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh');
        (new DatabaseSeeder())->run();
    }

    public function test_dashboard_and_monitoring_render_with_stats(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Status Workflow Penilaian');

        $this->actingAs($admin)
            ->get(route('monitoring'))
            ->assertStatus(200)
            ->assertSee('Monitoring Konsolidasi Unit Sekolah');
    }

    public function test_kepala_can_preview_and_finalize_immutable_report_card_snapshot(): void
    {
        $kepala = User::where('username', 'kepala')->firstOrFail();
        $student = Student::where('school_id', $kepala->school_id)
            ->where('class_name', 'Kelas 10')
            ->firstOrFail();

        // Preview works
        $this->actingAs($kepala)
            ->get(route('reports.show', $student))
            ->assertStatus(200)
            ->assertSee($student->name)
            ->assertSee('DRAFT / LIVE PREVIEW');

        // Finalize creates v1 snapshot
        $this->actingAs($kepala)
            ->post(route('reports.finalize', $student), [
                'homeroom_note' => 'Prestasi sangat baik semester ini.',
            ])
            ->assertRedirect();

        $rc = ReportCard::where('student_id', $student->id)->firstOrFail();
        $this->assertSame(1, $rc->version);
        $this->assertSame('final', $rc->status);
        $this->assertSame('Prestasi sangat baik semester ini.', $rc->homeroom_note);
        $this->assertDatabaseHas('audit_logs', [
            'action'       => 'report_card.finalized',
            'auditable_id' => $rc->id,
        ]);

        // Snapshot remains immutable even if school KKM or scores change later
        $originalAvg = $rc->snapshot['overall_average'];
        Score::where('student_id', $student->id)->update(['score' => 10]);
        School::where('id', $kepala->school_id)->update(['default_kkm' => 95]);

        $rcFresh = $rc->fresh();
        $this->assertEquals($originalAvg, $rcFresh->snapshot['overall_average']);
        $this->assertEquals(70, $rcFresh->snapshot['school']['default_kkm']);
    }

    public function test_guru_cannot_finalize_report_card_and_kepala_cannot_access_other_school_report(): void
    {
        $guru = User::where('username', 'guru_mtk')->firstOrFail();
        $kepalaSma = User::where('username', 'kepala')->firstOrFail();
        $smaStudent = Student::where('school_id', $kepalaSma->school_id)->firstOrFail();

        $sd = School::where('level', 'SD')->firstOrFail();
        $sdStudent = Student::where('school_id', $sd->id)->firstOrFail();

        $this->actingAs($guru)
            ->post(route('reports.finalize', $smaStudent))
            ->assertStatus(403);

        $this->actingAs($kepalaSma)
            ->get(route('reports.show', $sdStudent))
            ->assertStatus(403);
    }
}
