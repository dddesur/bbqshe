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
            // Kita letakkan setelah kolom status agar struktur tabel tetap rapi
            $table->string('closing_image')->nullable()->after('status');
            $table->text('closing_note')->nullable()->after('closing_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['closing_image', 'closing_note']);
        });
    }
};