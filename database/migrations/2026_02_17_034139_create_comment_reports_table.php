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
        Schema::create('comment_reports', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke User yang melaporkan
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Relasi ke Komentar yang dilaporkan
            $table->foreignId('comment_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();

            /**
             * KUNCI KEAMANAN:
             * Gabungan user_id dan comment_id harus unik.
             * Ini mencegah 1 user ID lapor 1 comment ID yang sama berkali-kali.
             */
            $table->unique(['user_id', 'comment_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comment_reports');
    }
};