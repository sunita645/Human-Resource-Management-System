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
        Schema::create('departments', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('department_name');
            $table->unsignedBigInteger('locations_id'); // Foreign key to locations
            $table->unsignedBigInteger('manager_id'); // Foreign key to manager
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('locations_id')->references('id')->on('locations')->onDelete('cascade');
            $table->foreign('manager_id')->references('id')->on('manager')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
