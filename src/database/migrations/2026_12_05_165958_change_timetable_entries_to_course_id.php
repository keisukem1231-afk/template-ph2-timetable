<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('timetable_entries', function (Blueprint $table) {
            // 消す列にくっついている制約を先に外す
            $table->dropUnique(['day', 'period']);
            $table->dropColumn(['day', 'period', 'title', 'room']);
            // 授業の情報は courses から引くので、どの授業かだけを持つ（同じ授業は1回だけ）
            $table->foreignId('course_id')->unique()->constrained('courses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->dropforeign(['course_id']);
            $table->dropunique(['course_id']);
            $table->dropcolumn(['course_id']);
            $table->integer('day');
            $table->integer('period');
            $table->string('title');
            $table->string('room')->nullable();
            $table->unique(['day', 'period']);
        });
    }
};
