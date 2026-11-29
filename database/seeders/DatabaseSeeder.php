<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{
    School, User, Student, Subject, Assessment, Score, Weight, Attitude,
    AcademicYear, Semester, GradeLevel, ClassGroup, StudentEnrollment, TeacherAssignment
};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // 1. Schools
        $schools = [];
        foreach ([['SD Takhasus', 'SD'], ['MTs Takhasus', 'MTs'], ['MA Takhasus', 'MA'], ['SMK Takhasus', 'SMK']] as [$name, $level]) {
            $schools[$level] = School::create([
                'name' => $name,
                'level' => $level,
                'address' => 'Gondang',
            ]);
        }

        $sd = $schools['SD'];
        $smp = $schools['MTs'];
        $sma = $schools['MA'];

        // 1b. Academic Year & Semesters
        $activeYear = AcademicYear::create([
            'name' => '2026/2027',
            'is_active' => true,
        ]);
        $activeSemester = Semester::create([
            'academic_year_id' => $activeYear->id,
            'name' => 'Ganjil',
            'number' => 1,
            'is_active' => true,
        ]);
        Semester::create([
            'academic_year_id' => $activeYear->id,
            'name' => 'Genap',
            'number' => 2,
            'is_active' => false,
        ]);

        // 1c. Grade Levels & Class Groups
        $classGroupsByLevel = [];
        $levelDefinitions = [
            'SD' => range(1, 6),
            'MTs' => range(7, 9),
            'MA' => range(10, 12),
            'SMK' => range(10, 12),
        ];
        foreach ($levelDefinitions as $lvl => $nums) {
            $sch = $schools[$lvl];
            foreach ($nums as $num) {
                $gl = GradeLevel::create([
                    'school_id' => $sch->id,
                    'code' => $lvl . ' ' . $num,
                    'name' => 'Kelas ' . $num,
                    'level_order' => $num,
                ]);
                $cg = ClassGroup::create([
                    'school_id' => $sch->id,
                    'grade_level_id' => $gl->id,
                    'academic_year_id' => $activeYear->id,
                    'name' => 'Kelas ' . $num,
                ]);
                $classGroupsByLevel[$lvl]['Kelas ' . $num] = $cg;
            }
        }

        // 2. Subjects & Weights per school
        $subjects = [];
        foreach ($schools as $level => $school) {
            foreach ([
                ['PAI', 'Pendidikan Agama Islam'],
                ['MTK', 'Matematika'],
                ['BIG', 'Bahasa Inggris'],
                ['BIN', 'Bahasa Indonesia'],
                ['TIK', 'Informatika'],
            ] as [$code, $name]) {
                $subjects[$level][$code] = Subject::create([
                    'school_id' => $school->id,
                    'code' => $code,
                    'name' => $name,
                ]);
            }

            $weights = [
                'Tugas' => 15,
                'Kuis' => 10,
                'Ulangan' => 15,
                'PTS' => 15,
                'PAS/SAS' => 25,
                'Praktik' => 5,
                'Proyek' => 5,
                'Portofolio' => 10,
            ];
            foreach ($weights as $type => $weight) {
                Weight::create([
                    'school_id' => $school->id,
                    'type' => $type,
                    'weight' => $weight,
                ]);
            }
        }

        // 3. Admin & Leadership
        User::create([
            'name' => 'Admin Yayasan',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'yayasan',
        ]);

        User::create([
            'name' => 'Kepala Sekolah MA',
            'username' => 'kepala',
            'password' => Hash::make('kepala123'),
            'role' => 'kepala',
            'school_id' => $sma->id,
        ]);

        User::create([
            'name' => 'Kepala Sekolah SD',
            'username' => 'kepala_sd',
            'password' => Hash::make('kepala123'),
            'role' => 'kepala',
            'school_id' => $sd->id,
        ]);

        User::create([
            'name' => 'Kepala Sekolah MTs',
            'username' => 'kepala_mts',
            'password' => Hash::make('kepala123'),
            'role' => 'kepala',
            'school_id' => $smp->id,
        ]);

        // 4. Guru per Mapel & Unit (SD, MTs, MA)
        // 4a. Guru SD
        $guruSdMtk = User::create([
            'name' => 'Guru Matematika SD',
            'username' => 'guru_sd_mtk',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $sd->id,
            'subject_id' => $subjects['SD']['MTK']->id,
        ]);
        $guruSdInggris = User::create([
            'name' => 'Guru Bahasa Inggris SD',
            'username' => 'guru_sd_inggris',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $sd->id,
            'subject_id' => $subjects['SD']['BIG']->id,
        ]);
        $guruSdIndo = User::create([
            'name' => 'Guru Bahasa Indonesia SD',
            'username' => 'guru_sd_indo',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $sd->id,
            'subject_id' => $subjects['SD']['BIN']->id,
        ]);
        $guruSdPai = User::create([
            'name' => 'Guru PAI SD',
            'username' => 'guru_sd_pai',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $sd->id,
            'subject_id' => $subjects['SD']['PAI']->id,
        ]);

        // 4b. Guru MTs
        $guruMtsMtk = User::create([
            'name' => 'Guru Matematika MTs',
            'username' => 'guru_mts_mtk',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $smp->id,
            'subject_id' => $subjects['MTs']['MTK']->id,
        ]);
        $guruMtsInggris = User::create([
            'name' => 'Guru Bahasa Inggris MTs',
            'username' => 'guru_mts_inggris',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $smp->id,
            'subject_id' => $subjects['MTs']['BIG']->id,
        ]);
        $guruMtsIndo = User::create([
            'name' => 'Guru Bahasa Indonesia MTs',
            'username' => 'guru_mts_indo',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $smp->id,
            'subject_id' => $subjects['MTs']['BIN']->id,
        ]);
        $guruMtsPai = User::create([
            'name' => 'Guru PAI MTs',
            'username' => 'guru_mts_pai',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $smp->id,
            'subject_id' => $subjects['MTs']['PAI']->id,
        ]);

        // 4c. Guru MA (MTK, Bahasa Inggris, Bahasa Indonesia, PAI)
        $guruMtk = User::create([
            'name' => 'Guru Matematika',
            'username' => 'guru_mtk',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $sma->id,
            'subject_id' => $subjects['MA']['MTK']->id,
        ]);

        $guruInggris = User::create([
            'name' => 'Guru Bahasa Inggris',
            'username' => 'guru_inggris',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $sma->id,
            'subject_id' => $subjects['MA']['BIG']->id,
        ]);

        $guruIndo = User::create([
            'name' => 'Guru Bahasa Indonesia',
            'username' => 'guru_indo',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $sma->id,
            'subject_id' => $subjects['MA']['BIN']->id,
        ]);

        $guruDemo = User::create([
            'name' => 'Guru Demo (PAI)',
            'username' => 'guru',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'school_id' => $sma->id,
            'subject_id' => $subjects['MA']['PAI']->id,
        ]);

        // 5. Random Students separated by level:
        //    SD: Kelas 1 - 6 (6 classes)
        //    SMP: Kelas 7 - 9 (3 classes)
        //    SMA: Kelas 10 - 12 (3 classes)
        $maleFirst = [
            'Ahmad', 'Budi', 'Bagas', 'Dani', 'Eko', 'Fajar', 'Galih', 'Hendra',
            'Ilham', 'Joko', 'Kevin', 'Lukman', 'Maulana', 'Naufal', 'Oki',
            'Pratama', 'Rafi', 'Rizky', 'Satria', 'Taufik', 'Wahyu', 'Yusuf', 'Zaki'
        ];
        $femaleFirst = [
            'Aisyah', 'Bunga', 'Citra', 'Dinda', 'Eka', 'Fitri', 'Gita', 'Hana',
            'Intan', 'Jasmine', 'Kartika', 'Lestari', 'Maya', 'Nabila', 'Putri',
            'Qonita', 'Rahma', 'Sari', 'Tiara', 'Umi', 'Vina', 'Wulan', 'Zahra'
        ];
        $lastNames = [
            'Pratama', 'Saputra', 'Wijaya', 'Kusuma', 'Hidayat', 'Nugroho',
            'Santoso', 'Ramadhan', 'Permana', 'Fauzan', 'Setiawan', 'Utami',
            'Rahmawati', 'Puspita', 'Lestari', 'Mahendra', 'Kurniawan', 'Suryani'
        ];

        $classConfig = [
            'SD' => [
                'school' => $sd,
                'classes' => ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
                'baseAge' => 7,
            ],
            'MTs' => [
                'school' => $smp,
                'classes' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
                'baseAge' => 13,
            ],
            'MA' => [
                'school' => $sma,
                'classes' => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
                'baseAge' => 16,
            ],
        ];

        $studentsBySchoolClass = [];
        $nisCounter = 1001;
        $usedNames = [];

        foreach ($classConfig as $level => $cfg) {
            $school = $cfg['school'];
            foreach ($cfg['classes'] as $classIdx => $className) {
                for ($k = 0; $k < 5; $k++) {
                    $gender = ($k % 2 === 0) ? 'L' : 'P';
                    do {
                        $first = $gender === 'L'
                            ? $maleFirst[array_rand($maleFirst)]
                            : $femaleFirst[array_rand($femaleFirst)];
                        $last = $lastNames[array_rand($lastNames)];
                        $fullName = $first . ' ' . $last;
                    } while (isset($usedNames[$fullName]));
                    $usedNames[$fullName] = true;

                    $nis = (string)$nisCounter;
                    $nisn = '00' . (100000 + $nisCounter);
                    $age = $cfg['baseAge'] + $classIdx;

                    $s = Student::create([
                        'school_id' => $school->id,
                        'nis' => $nis,
                        'nisn' => $nisn,
                        'name' => $fullName,
                        'gender' => $gender,
                        'class_name' => $className,
                        'birth_place' => 'Gondang',
                        'birth_date' => Carbon::now()->subYears($age)->subDays(rand(1, 300)),
                        'address' => 'Gondang',
                        'parent_name' => 'Wali ' . $fullName,
                    ]);

                    $studentsBySchoolClass[$level][$className][] = $s;

                    StudentEnrollment::create([
                        'student_id' => $s->id,
                        'class_group_id' => $classGroupsByLevel[$level][$className]->id,
                        'academic_year_id' => $activeYear->id,
                        'semester_id' => $activeSemester->id,
                        'status' => 'active',
                    ]);

                    User::create([
                        'name' => $fullName,
                        'username' => 'siswa' . $nis,
                        'password' => Hash::make('siswa123'),
                        'role' => 'siswa',
                        'school_id' => $school->id,
                        'student_id' => $s->id,
                    ]);

                    User::create([
                        'name' => 'Wali ' . $fullName,
                        'username' => 'wali' . $nis,
                        'password' => Hash::make('wali123'),
                        'role' => 'wali',
                        'school_id' => $school->id,
                        'parent_student_id' => $s->id,
                    ]);

                    $nisCounter++;
                }
            }
        }

        // 5b. Teacher Assignments (SD, MTs, MA)
        $sdClasses = ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'];
        foreach ([
            [$guruSdMtk, $subjects['SD']['MTK']],
            [$guruSdInggris, $subjects['SD']['BIG']],
            [$guruSdIndo, $subjects['SD']['BIN']],
            [$guruSdPai, $subjects['SD']['PAI']],
        ] as [$teacher, $subj]) {
            foreach ($sdClasses as $clsName) {
                TeacherAssignment::create([
                    'teacher_id' => $teacher->id,
                    'school_id' => $sd->id,
                    'subject_id' => $subj->id,
                    'class_group_id' => $classGroupsByLevel['SD'][$clsName]->id,
                    'academic_year_id' => $activeYear->id,
                    'semester_id' => $activeSemester->id,
                    'is_active' => true,
                ]);
            }
        }

        $mtsClasses = ['Kelas 7', 'Kelas 8', 'Kelas 9'];
        foreach ([
            [$guruMtsMtk, $subjects['MTs']['MTK']],
            [$guruMtsInggris, $subjects['MTs']['BIG']],
            [$guruMtsIndo, $subjects['MTs']['BIN']],
            [$guruMtsPai, $subjects['MTs']['PAI']],
        ] as [$teacher, $subj]) {
            foreach ($mtsClasses as $clsName) {
                TeacherAssignment::create([
                    'teacher_id' => $teacher->id,
                    'school_id' => $smp->id,
                    'subject_id' => $subj->id,
                    'class_group_id' => $classGroupsByLevel['MTs'][$clsName]->id,
                    'academic_year_id' => $activeYear->id,
                    'semester_id' => $activeSemester->id,
                    'is_active' => true,
                ]);
            }
        }

        $smaClasses = ['Kelas 10', 'Kelas 11', 'Kelas 12'];
        foreach ([
            [$guruMtk, $subjects['MA']['MTK']],
            [$guruInggris, $subjects['MA']['BIG']],
            [$guruIndo, $subjects['MA']['BIN']],
            [$guruDemo, $subjects['MA']['PAI']],
        ] as [$teacher, $subj]) {
            foreach ($smaClasses as $clsName) {
                TeacherAssignment::create([
                    'teacher_id' => $teacher->id,
                    'school_id' => $sma->id,
                    'subject_id' => $subj->id,
                    'class_group_id' => $classGroupsByLevel['MA'][$clsName]->id,
                    'academic_year_id' => $activeYear->id,
                    'semester_id' => $activeSemester->id,
                    'is_active' => true,
                ]);
            }
        }

        // 6. Assessments & Scores per Guru (SMA)
        $mtkSub = $subjects['MA']['MTK'];
        $aMtk1 = Assessment::create([
            'school_id' => $sma->id,
            'academic_year_id' => $activeYear->id,
            'semester_id' => $activeSemester->id,
            'class_group_id' => $classGroupsByLevel['MA']['Kelas 10']->id,
            'subject_id' => $mtkSub->id,
            'teacher_id' => $guruMtk->id,
            'title' => 'Tugas 1 - Persamaan Kuadrat',
            'type' => 'Tugas',
            'category' => 'Formatif',
            'class_name' => 'Kelas 10',
            'date' => Carbon::now()->subDays(12),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['MA']['Kelas 10'] as $st) {
            Score::create(['assessment_id' => $aMtk1->id, 'student_id' => $st->id, 'score' => rand(80, 95)]);
        }

        $aMtk2 = Assessment::create([
            'school_id' => $sma->id,
            'subject_id' => $mtkSub->id,
            'teacher_id' => $guruMtk->id,
            'title' => 'PTS Matematika Gasal',
            'type' => 'PTS',
            'category' => 'Sumatif',
            'class_name' => 'Kelas 10',
            'date' => Carbon::now()->subDays(5),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['MA']['Kelas 10'] as $st) {
            Score::create(['assessment_id' => $aMtk2->id, 'student_id' => $st->id, 'score' => rand(75, 92)]);
        }

        $aMtk3 = Assessment::create([
            'school_id' => $sma->id,
            'subject_id' => $mtkSub->id,
            'teacher_id' => $guruMtk->id,
            'title' => 'Tugas 1 - Aljabar Lanjutan',
            'type' => 'Tugas',
            'category' => 'Formatif',
            'class_name' => 'Kelas 11',
            'date' => Carbon::now()->subDays(10),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['MA']['Kelas 11'] as $st) {
            Score::create(['assessment_id' => $aMtk3->id, 'student_id' => $st->id, 'score' => rand(78, 90)]);
        }

        $ingSub = $subjects['MA']['BIG'];
        $aIng1 = Assessment::create([
            'school_id' => $sma->id,
            'subject_id' => $ingSub->id,
            'teacher_id' => $guruInggris->id,
            'title' => 'Daily Quiz - Vocabulary & Grammar',
            'type' => 'Kuis',
            'category' => 'Formatif',
            'class_name' => 'Kelas 10',
            'date' => Carbon::now()->subDays(8),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['MA']['Kelas 10'] as $st) {
            Score::create(['assessment_id' => $aIng1->id, 'student_id' => $st->id, 'score' => rand(82, 98)]);
        }

        $aIng2 = Assessment::create([
            'school_id' => $sma->id,
            'subject_id' => $ingSub->id,
            'teacher_id' => $guruInggris->id,
            'title' => 'Midterm Test English',
            'type' => 'PTS',
            'category' => 'Sumatif',
            'class_name' => 'Kelas 12',
            'date' => Carbon::now()->subDays(4),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['MA']['Kelas 12'] as $st) {
            Score::create(['assessment_id' => $aIng2->id, 'student_id' => $st->id, 'score' => rand(77, 94)]);
        }

        $indoSub = $subjects['MA']['BIN'];
        $aIndo1 = Assessment::create([
            'school_id' => $sma->id,
            'subject_id' => $indoSub->id,
            'teacher_id' => $guruIndo->id,
            'title' => 'Teks Laporan Hasil Observasi',
            'type' => 'Tugas',
            'category' => 'Formatif',
            'class_name' => 'Kelas 10',
            'date' => Carbon::now()->subDays(9),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['MA']['Kelas 10'] as $st) {
            Score::create(['assessment_id' => $aIndo1->id, 'student_id' => $st->id, 'score' => rand(80, 93)]);
        }

        $aIndo2 = Assessment::create([
            'school_id' => $sma->id,
            'subject_id' => $indoSub->id,
            'teacher_id' => $guruIndo->id,
            'title' => 'Ulangan Teks Eksplanasi',
            'type' => 'Ulangan',
            'category' => 'Formatif',
            'class_name' => 'Kelas 11',
            'date' => Carbon::now()->subDays(6),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['MA']['Kelas 11'] as $st) {
            Score::create(['assessment_id' => $aIndo2->id, 'student_id' => $st->id, 'score' => rand(84, 96)]);
        }

        $paiSub = $subjects['MA']['PAI'];
        $aPai1 = Assessment::create([
            'school_id' => $sma->id,
            'subject_id' => $paiSub->id,
            'teacher_id' => $guruDemo->id,
            'title' => 'Tadarus & Hafalan Surat Pendek',
            'type' => 'Praktik',
            'category' => 'Formatif',
            'class_name' => 'Kelas 10',
            'date' => Carbon::now()->subDays(7),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['MA']['Kelas 10'] as $st) {
            Score::create(['assessment_id' => $aPai1->id, 'student_id' => $st->id, 'score' => rand(85, 98)]);
        }

        // Sample Assessments for SD & MTs
        $aSd1 = Assessment::create([
            'school_id' => $sd->id,
            'academic_year_id' => $activeYear->id,
            'semester_id' => $activeSemester->id,
            'class_group_id' => $classGroupsByLevel['SD']['Kelas 1']->id,
            'subject_id' => $subjects['SD']['MTK']->id,
            'teacher_id' => $guruSdMtk->id,
            'title' => 'Latihan Berhitung Dasar',
            'type' => 'Tugas',
            'category' => 'Formatif',
            'class_name' => 'Kelas 1',
            'date' => Carbon::now()->subDays(3),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['SD']['Kelas 1'] as $st) {
            Score::create(['assessment_id' => $aSd1->id, 'student_id' => $st->id, 'score' => rand(80, 96)]);
        }

        $aSmp1 = Assessment::create([
            'school_id' => $smp->id,
            'academic_year_id' => $activeYear->id,
            'semester_id' => $activeSemester->id,
            'class_group_id' => $classGroupsByLevel['MTs']['Kelas 7']->id,
            'subject_id' => $subjects['MTs']['MTK']->id,
            'teacher_id' => $guruMtsMtk->id,
            'title' => 'Ulangan Bilangan Bulat',
            'type' => 'Ulangan',
            'category' => 'Formatif',
            'class_name' => 'Kelas 7',
            'date' => Carbon::now()->subDays(3),
            'max_score' => 100,
        ]);
        foreach ($studentsBySchoolClass['MTs']['Kelas 7'] as $st) {
            Score::create(['assessment_id' => $aSmp1->id, 'student_id' => $st->id, 'score' => rand(78, 94)]);
        }

        // 7. Attitudes
        foreach ($studentsBySchoolClass['MA']['Kelas 10'] as $st) {
            Attitude::create([
                'student_id' => $st->id,
                'teacher_id' => $guruMtk->id,
                'semester' => 'Ganjil',
                'discipline' => rand(3, 4),
                'responsibility' => rand(3, 4),
                'honesty' => rand(3, 4),
                'cooperation' => rand(3, 4),
                'note' => 'Perkembangan sikap dan kedisiplinan sangat baik.',
            ]);
        }

        foreach ($studentsBySchoolClass['MA']['Kelas 11'] as $st) {
            Attitude::create([
                'student_id' => $st->id,
                'teacher_id' => $guruIndo->id,
                'semester' => 'Ganjil',
                'discipline' => rand(3, 4),
                'responsibility' => rand(3, 4),
                'honesty' => rand(3, 4),
                'cooperation' => rand(3, 4),
                'note' => 'Aktif dalam kerja kelompok dan santun.',
            ]);
        }
    }
}
