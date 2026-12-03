<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel categories untuk mengelompokkan lowongan magang.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // Nama kategori dibuat unik agar tidak ada kategori ganda
            $table->string('name')->unique();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel categories saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
