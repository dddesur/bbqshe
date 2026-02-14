<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            // Kolom yang WAJIB ada sesuai Form & Model:
            $table->string('department');     // Quality, Safety, Environment
            $table->string('category');       // Jenis laporan (GMP, Food Safety, dll)
            $table->date('incident_date');    // Tanggal Temuan
            $table->string('incident_time');  // Jam Temuan
            $table->string('title');          // Judul Laporan
            $table->string('location');       // Lokasi Area
            $table->text('description');      // Detail Temuan
            
            // Foto harus nullable agar tidak error kalau user tidak upload foto
            $table->string('evidence_photo')->nullable(); 
            
            $table->string('status')->default('open');
            $table->integer('likes_count')->default(0); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};