<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel companies untuk menyimpan profil perusahaan mitra.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            // Relasi ke pemilik akun perusahaan; hapus perusahaan jika user dihapus
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('address');
            $table->string('phone');
            $table->string('website')->nullable();
            $table->text('description');
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel companies saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
