<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel internships untuk menyimpan daftar lowongan magang.
     */
    public function up(): void
    {
        Schema::create('internships', function (Blueprint $table) {
            $table->id();
            // Relasi ke perusahaan pembuat lowongan; hapus lowongan jika perusahaan dihapus
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            // Relasi ke kategori lowongan
            $table->foreignId('category_id')->constrained();
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->integer('quota');
            $table->date('deadline');
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel internships saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};
