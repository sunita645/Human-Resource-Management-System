<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('job_title');
            $table->string('job_grade')->nullable();      // Job grade
            $table->decimal('min_salary', 10, 2)->nullable(); // Minimum salary
            $table->decimal('max_salary', 10, 2)->nullable(); // Maximum salary
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
