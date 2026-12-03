<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Mengisi 5 kategori bidang magang utama.
     */
    public function run(): void
    {
        $categories = [
            'Software Development',
            'UI/UX Design',
            'Data & AI',
            'Digital Marketing',
            'Network',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
