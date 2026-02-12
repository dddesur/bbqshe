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
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Link ke pelapor
            $table->string('title'); // Judul Laporan
            $table->text('description'); // Detail Temuan
            $table->string('evidence_photo'); // Nama file foto
            $table->string('category'); // BBQ atau BBS
            $table->string('location'); // Lokasi Area
            $table->integer('likes_count')->default(0); // Fitur Like Sosmed
            $table->timestamps();
        });
    }
};
