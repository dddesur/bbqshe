<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->string('nik')->unique(); 
            // Tambahkan email karena Laravel Breeze butuh ini
            $table->string('email')->unique(); 
            $table->string('anonymous_code')->unique();
            // Tambahkan avatar agar bisa simpan robot pilihan
            $table->string('avatar')->nullable(); 
            $table->integer('points')->default(0); 
            $table->string('password');
            $table->enum('role', ['employee', 'admin', 'department'])->default('employee');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
