<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::table('suggestions', function (Blueprint $table) {
        // status: 0 = Belum Dibaca, 1 = Sudah Dibaca, 2 = Diarsipkan
        $table->integer('status')->default(0)->after('is_anonymous');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suggestions', function (Blueprint $table) {
            //
        });
    }
};
