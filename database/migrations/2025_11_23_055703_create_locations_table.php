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
        Schema::create('locations', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('street_address');
            $table->string('postal_code')->nullable();
            $table->string('city');
            $table->string('state_province')->nullable();
            $table->unsignedBigInteger('countries_id'); // Foreign key to countries
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('countries_id')->references('id')->on('countries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
