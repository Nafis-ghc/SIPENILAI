<?php

namespace Tests\Feature;

use App\Models\{
    AcademicYear,
    Assessment,
    ClassGroup,
    GradeLevel,
    School,
    Semester,
    Student,
    StudentEnrollment,
    TeacherAssignment,
    User
};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class AcademicFoundationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh');
        (new DatabaseSeeder())->run();
    }

    public function test_academic_foundation_seeded_correctly(): void
    {

        $this->assertNotNull(AcademicYear::active());
        $this->assertNotNull(Semester::active());

        $sd = School::where('level', 'SD')->firstOrFail();
        $smp = School::where('level', 'SMP')->firstOrFail();
        $sma = School::where('level', 'SMA')->firstOrFail();

        $this->assertEquals(6, GradeLevel::where('school_id', $sd->id)->count());
        $this->assertEquals(3, GradeLevel::where('school_id', $smp->id)->count());
        $this->assertEquals(3, GradeLevel::where('school_id', $sma->id)->count());

        $this->assertEquals(30, Student::where('school_id', $sd->id)->count());
        $this->assertEquals(15, Student::where('school_id', $smp->id)->count());
        $this->assertEquals(15, Student::where('school_id', $sma->id)->count());
        $this->assertEquals(60, StudentEnrollment::where('status', 'active')->count());
        $this->assertGreaterThan(0, TeacherAssignment::count());
    }

    public function test_kepala_cannot_edit_student_from_another_school(): void
    {
        $kepalaSma = User::where('username', 'kepala')->firstOrFail();
        $sd = School::where('level', 'SD')->firstOrFail();
        $sdStudent = Student::where('school_id', $sd->id)->firstOrFail();

        $response = $this->actingAs($kepalaSma)->get(route('students.edit', $sdStudent));
        $response->assertStatus(403);
    }

    public function test_guru_cannot_access_student_edit_or_other_teachers_assessment(): void
    {
        $guruMtk = User::where('username', 'guru_mtk')->firstOrFail();
        $guruInggris = User::where('username', 'guru_inggris')->firstOrFail();
        $smaStudent = Student::where('school_id', $guruMtk->school_id)->firstOrFail();
        $inggrisAssessment = Assessment::where('teacher_id', $guruInggris->id)->firstOrFail();

        $this->actingAs($guruMtk)
            ->get(route('students.edit', $smaStudent))
            ->assertStatus(403);

        $this->actingAs($guruMtk)
            ->get(route('assessments.edit', $inggrisAssessment))
            ->assertStatus(403);
    }

    public function test_assessment_edit_displays_students_and_bootstrap_pagination_renders(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $sdAssessment = Assessment::whereHas('school', fn($q) => $q->where('level', 'SD'))->firstOrFail();

        $this->actingAs($admin)
            ->get(route('assessments.edit', $sdAssessment))
            ->assertStatus(200)
            ->assertSee('Daftar Input Nilai Siswa')
            ->assertDontSee('Tidak ditemukan data siswa');

        $studentsResponse = $this->actingAs($admin)->get(route('students.index'));
        $studentsResponse->assertStatus(200)
            ->assertSee('class="pagination"', false)
            ->assertSee('Semester Ganjil');
    }
}
