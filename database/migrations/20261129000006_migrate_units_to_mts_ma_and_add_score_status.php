<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Safe non-destructive unit migration: SMP -> MTs, SMA -> MA
        $smpSchools = DB::table('schools')->where('level', 'SMP')->get();
        foreach ($smpSchools as $school) {
            $newName = str_replace('SMP', 'MTs', $school->name);
            DB::table('schools')->where('id', $school->id)->update([
                'level' => 'MTs',
                'name'  => $newName,
            ]);
        }

        $smaSchools = DB::table('schools')->where('level', 'SMA')->get();
        foreach ($smaSchools as $school) {
            $newName = str_replace('SMA', 'MA', $school->name);
            DB::table('schools')->where('id', $school->id)->update([
                'level' => 'MA',
                'name'  => $newName,
            ]);
        }

        // Update grade_levels codes safely (SMP 7 -> MTs 7, SMA 10 -> MA 10)
        $gradeLevels = DB::table('grade_levels')
            ->where(function ($q) {
                $q->where('code', 'like', 'SMP %')->orWhere('code', 'like', 'SMA %');
            })
            ->get();

        foreach ($gradeLevels as $gl) {
            $newCode = preg_replace('/^SMP\s+/', 'MTs ', $gl->code);
            $newCode = preg_replace('/^SMA\s+/', 'MA ', $newCode);
            DB::table('grade_levels')->where('id', $gl->id)->update(['code' => $newCode]);
        }

        // 2. Make scores.score nullable and add status + attendance_status columns
        Schema::table('scores', function (Blueprint $table) {
            $table->decimal('score', 5, 2)->nullable()->change();
            $table->string('status', 32)->default('graded')->after('score')->index();
            $table->string('attendance_status', 32)->nullable()->after('status');
        });

        // Ensure existing rows with null score are marked not_graded, others graded
        DB::table('scores')->whereNull('score')->update(['status' => 'not_graded']);
        DB::table('scores')->whereNotNull('score')->update(['status' => 'graded']);

        // 3. Add is_active to teacher_assignments for active assignment filtering
        if (!Schema::hasColumn('teacher_assignments', 'is_active')) {
            Schema::table('teacher_assignments', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('semester_id')->index();
            });
        }
    }

    public function down(): void {
        if (Schema::hasColumn('teacher_assignments', 'is_active')) {
            Schema::table('teacher_assignments', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }

        Schema::table('scores', function (Blueprint $table) {
            $table->dropColumn(['status', 'attendance_status']);
        });

        // Revert unit names safely
        DB::table('schools')->where('level', 'MTs')->get()->each(function ($s) {
            DB::table('schools')->where('id', $s->id)->update([
                'level' => 'SMP',
                'name'  => str_replace('MTs', 'SMP', $s->name),
            ]);
        });
        DB::table('schools')->where('level', 'MA')->get()->each(function ($s) {
            DB::table('schools')->where('id', $s->id)->update([
                'level' => 'SMA',
                'name'  => str_replace('MA', 'SMA', $s->name),
            ]);
        });
    }
};
