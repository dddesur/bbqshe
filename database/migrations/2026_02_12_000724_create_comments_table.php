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
    Schema::create('comments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('report_id')->constrained()->onDelete('cascade'); // Terhubung ke laporan
        $table->foreignId('user_id')->constrained()->onDelete('cascade');   // Terhubung ke pembuat komentar
        $table->text('content'); // Isi diskusi
        $table->timestamps();
    });
}
};
