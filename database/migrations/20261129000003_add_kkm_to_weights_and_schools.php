<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('weights', function (Blueprint $table) {
            // KKM/KKTP: minimum mastery threshold per assessment type, school-wide
            $table->decimal('kkm', 5, 2)->nullable()->after('weight');
        });

        // School-level minimum passing grade (global KKM)
        Schema::table('schools', function (Blueprint $table) {
            $table->decimal('default_kkm', 5, 2)->default(70)->after('address');
        });
    }

    public function down(): void {
        Schema::table('weights', function (Blueprint $table) {
            $table->dropColumn('kkm');
        });
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('default_kkm');
        });
    }
};
