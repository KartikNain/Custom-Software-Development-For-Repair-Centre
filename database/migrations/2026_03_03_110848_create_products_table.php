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
        Schema::create('setTimeShedule', function (Blueprint $table) {
            $table->id();
            $table->string('minuts');
            $table->string('hours');
            $table->string('day');
            $table->string('month');
            $table->string('weekday');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setTimeShedule');
    }
};
