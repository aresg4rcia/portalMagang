<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Kolom yang boleh diisi secara massal (mass assignment)
    protected $fillable = [
        'name',
    ];

    /**
     * Relasi satu ke banyak: satu kategori memiliki banyak lowongan magang.
     */
    public function internships(): HasMany
    {
        return $this->hasMany(Internship::class);
    }
}
