<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('interviews', function (Blueprint $table) {
        $table->string('interview_location')->nullable();
        $table->dateTime('interview_time')->nullable();
    });
}

public function down()
{
    Schema::table('interviews', function (Blueprint $table) {
        $table->dropColumn(['interview_location', 'interview_time']);
    });
}

};
