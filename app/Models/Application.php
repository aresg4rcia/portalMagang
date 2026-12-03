<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    // Kolom yang boleh diisi secara massal (mass assignment)
    protected $fillable = [
        'internship_id',
        'user_id',
        'cv_path',
        'cover_letter',
        'status',
    ];

    /**
     * Relasi kebalikan: lamaran ditujukan ke satu lowongan magang.
     */
    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class);
    }

    /**
     * Relasi kebalikan: lamaran dikirim oleh satu user mahasiswa.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
