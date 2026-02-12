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
    Schema::table('reports', function (Blueprint $table) {
        // Menambahkan kolom yang kurang agar tidak error lagi
        $table->string('department')->after('user_id')->nullable();
        $table->date('incident_date')->after('department')->nullable();
        $table->time('incident_time')->after('incident_date')->nullable();
    });
    }
};
