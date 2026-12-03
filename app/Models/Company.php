<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    // Kolom yang boleh diisi secara massal (mass assignment)
    protected $fillable = [
        'user_id',
        'name',
        'address',
        'phone',
        'website',
        'description',
    ];

    /**
     * Relasi kebalikan: profil perusahaan dimiliki oleh satu user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi satu ke banyak: satu perusahaan dapat membuka banyak lowongan magang.
     */
    public function internships(): HasMany
    {
        return $this->hasMany(Internship::class);
    }
}
