<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Course codes are NOT unique in the source list (e.g. LS, DFC,
            // DMS, DMA each appear twice), so no unique index here.
            $table->string('course_code')->nullable()->after('slug');
            $table->string('minimum_qualification')->nullable()->after('course_code');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['course_code', 'minimum_qualification']);
        });
    }
};
