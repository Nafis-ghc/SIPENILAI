<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('assessments', function (Blueprint $table) {
            $table->foreignId('academic_year_id')->nullable()->after('school_id')->constrained('academic_years')->nullOnDelete();
            $table->foreignId('semester_id')->nullable()->after('academic_year_id')->constrained('semesters')->nullOnDelete();
            $table->foreignId('class_group_id')->nullable()->after('semester_id')->constrained('class_groups')->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropForeign(['class_group_id']);
            $table->dropForeign(['semester_id']);
            $table->dropForeign(['academic_year_id']);
            $table->dropColumn(['academic_year_id', 'semester_id', 'class_group_id']);
        });
    }
};
