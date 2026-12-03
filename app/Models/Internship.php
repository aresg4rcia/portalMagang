<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Internship extends Model
{
    // Kolom yang boleh diisi secara massal (mass assignment)
    protected $fillable = [
        'company_id',
        'category_id',
        'title',
        'description',
        'location',
        'quota',
        'deadline',
        'status',
    ];

    /**
     * Konversi otomatis tipe data atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'quota' => 'integer',
        ];
    }

    /**
     * Relasi kebalikan: lowongan magang dimiliki oleh satu perusahaan.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Relasi kebalikan: lowongan magang termasuk dalam satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi satu ke banyak: satu lowongan dapat menerima banyak lamaran.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
