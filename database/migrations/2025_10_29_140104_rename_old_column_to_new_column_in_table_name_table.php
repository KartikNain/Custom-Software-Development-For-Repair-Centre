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
        Schema::table('CustomerItemsList', function (Blueprint $table) {
            //
             $table->renameColumn('tag_name', 'tag_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('CustomerItemsList', function (Blueprint $table) {
            //
           
        });
    }
};
