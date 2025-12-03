<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->unsignedBigInteger('job_grade_id')->nullable()->after('job_grade');

            $table->foreign('job_grade_id')
                  ->references('id')
                  ->on('job_grades')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropForeign(['job_grade_id']);
            $table->dropColumn('job_grade_id');
        });
    }
};
