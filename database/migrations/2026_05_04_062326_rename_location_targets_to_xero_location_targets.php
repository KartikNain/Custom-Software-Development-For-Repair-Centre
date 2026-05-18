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
        Schema::rename('location_targets', 'xero_location_targets');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('xero_location_targets', function (Blueprint $table) {
            //
        });
    }
};
