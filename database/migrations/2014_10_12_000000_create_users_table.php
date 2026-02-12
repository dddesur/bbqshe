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
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama asli karyawan
        $table->string('nik')->unique(); // Untuk login
        $table->string('anonymous_code')->unique(); // Nama samaran di beranda
        $table->integer('points')->default(0); // Reward lapor temuan
        $table->string('password');
        $table->enum('role', ['employee', 'admin', 'department'])->default('employee');
        $table->rememberToken();
        $table->timestamps();
    });
}
};
