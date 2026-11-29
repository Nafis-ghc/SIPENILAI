<?php

namespace Tests\Feature;

use App\Models\{
    Assessment,
    ClassGroup,
    School,
    Score,
    Semester,
    Student,
    Subject,
    User
};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class RevisionFeaturesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh');
        (new DatabaseSeeder())->run();
    }

    public function test_guru_dashboard_displays_active_teacher_assignments(): void
    {
        $guru = User::where('username', 'guru_mtk')->firstOrFail();

        $res = $this->actingAs($guru)->get(route('dashboard'));
        $res->assertStatus(200);
        $res->assertSee('Penugasan Mengajar Aktif');
        $res->assertSee('Matematika');
        $res->assertSee('Kelas 10');
        $res->assertSee('MA');
    }

    public function test_assessment_edit_loads_full_enrolled_roster_including_ungraded_students(): void
    {
        $guru = User::where('username', 'guru_mtk')->firstOrFail();
        $ma = School::where('level', 'MA')->firstOrFail();
        $mtk = Subject::where('school_id', $ma->id)->where('code', 'MTK')->firstOrFail();
        $cg10 = ClassGroup::where('school_id', $ma->id)->where('name', 'Kelas 10')->firstOrFail();
        $semester = Semester::active();

        $assessment = Assessment::create([
            'school_id'        => $ma->id,
            'academic_year_id' => $semester->academic_year_id,
            'semester_id'      => $semester->id,
            'class_group_id'   => $cg10->id,
            'subject_id'       => $mtk->id,
            'teacher_id'       => $guru->id,
            'title'            => 'Ulangan Baru Tanpa Nilai',
            'type'             => 'Ulangan',
            'category'         => 'Formatif',
            'class_name'       => 'Kelas 10',
            'date'             => now()->toDateString(),
            'max_score'        => 100,
        ]);

        // Pastikan seluruh 5 siswa Kelas 10 muncul meskipun 0 score di DB
        $res = $this->actingAs($guru)->get(route('assessments.edit', $assessment));
        $res->assertStatus(200);
        $res->assertSee('0 / 5');
        $res->assertSee('5 Siswa');
        $res->assertSee('Belum Dinilai');
    }

    public function test_score_statuses_save_null_score_for_absent_and_excused_without_treating_as_zero(): void
    {
        $guru = User::where('username', 'guru_mtk')->firstOrFail();
        $ma = School::where('level', 'MA')->firstOrFail();
        $mtk = Subject::where('school_id', $ma->id)->where('code', 'MTK')->firstOrFail();
        $cg10 = ClassGroup::where('school_id', $ma->id)->where('name', 'Kelas 10')->firstOrFail();
        $semester = Semester::active();

        $students = Student::where('school_id', $ma->id)->where('class_name', 'Kelas 10')->orderBy('id')->get();
        $s1 = $students[0];
        $s2 = $students[1];

        $assessment = Assessment::create([
            'school_id'        => $ma->id,
            'academic_year_id' => $semester->academic_year_id,
            'semester_id'      => $semester->id,
            'class_group_id'   => $cg10->id,
            'subject_id'       => $mtk->id,
            'teacher_id'       => $guru->id,
            'title'            => 'Kuis Status Khusus',
            'type'             => 'Kuis',
            'category'         => 'Formatif',
            'class_name'       => 'Kelas 10',
            'date'             => now()->toDateString(),
            'max_score'        => 100,
        ]);

        $res = $this->actingAs($guru)->post(route('assessments.scores', $assessment), [
            'scores' => [
                $s1->id => '90',
                $s2->id => '0', // even if 0 passed, absent status must force null
            ],
            'statuses' => [
                $s1->id => Score::STATUS_GRADED,
                $s2->id => Score::STATUS_ABSENT,
            ],
            'notes' => [
                $s2->id => 'Sakit demam',
            ],
        ]);
        $res->assertRedirect();

        $sc1 = Score::where('assessment_id', $assessment->id)->where('student_id', $s1->id)->firstOrFail();
        $this->assertEquals(90.0, $sc1->score);
        $this->assertEquals(Score::STATUS_GRADED, $sc1->status);

        $sc2 = Score::where('assessment_id', $assessment->id)->where('student_id', $s2->id)->firstOrFail();
        $this->assertNull($sc2->score);
        $this->assertEquals(Score::STATUS_ABSENT, $sc2->status);
        $this->assertEquals('absent', $sc2->attendance_status);
        $this->assertEquals('Sakit demam', $sc2->note);
    }

    public function test_deterministic_audit_center_renders_and_detects_findings(): void
    {
        $guru = User::where('username', 'guru_mtk')->firstOrFail();
        $ma = School::where('level', 'MA')->firstOrFail();
        $mtk = Subject::where('school_id', $ma->id)->where('code', 'MTK')->firstOrFail();
        $cg10 = ClassGroup::where('school_id', $ma->id)->where('name', 'Kelas 10')->firstOrFail();
        $semester = Semester::active();

        Assessment::create([
            'school_id'        => $ma->id,
            'academic_year_id' => $semester->academic_year_id,
            'semester_id'      => $semester->id,
            'class_group_id'   => $cg10->id,
            'subject_id'       => $mtk->id,
            'teacher_id'       => $guru->id,
            'title'            => 'Penilaian Belum Lengkap Audit',
            'type'             => 'Tugas',
            'category'         => 'Formatif',
            'class_name'       => 'Kelas 10',
            'date'             => now()->toDateString(),
            'max_score'        => 100,
            'status'           => 'submitted',
        ]);

        $res = $this->actingAs($guru)->get(route('audit.index'));
        $res->assertStatus(200);
        $res->assertSee('Audit Kelengkapan');
        $res->assertSee('Penilaian Belum Lengkap Audit');
    }
}
