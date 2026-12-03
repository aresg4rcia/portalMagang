<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel applications untuk menyimpan lamaran magang mahasiswa.
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            // Relasi ke lowongan dan pelamar; hapus lamaran jika lowongan atau user dihapus
            $table->foreignId('internship_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('cv_path');
            $table->text('cover_letter');
            $table->enum('status', ['dikirim', 'diproses', 'diterima', 'ditolak'])->default('dikirim');
            $table->timestamps();

            // Mencegah satu mahasiswa melamar dua kali ke lowongan yang sama
            $table->unique(['internship_id', 'user_id']);
        });
    }

    /**
     * Menghapus tabel applications saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
