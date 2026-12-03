<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seluruh seeder data awal InternHub secara berurutan.
     */
    public function run(): void
    {
        $this->call([
            UserCompanySeeder::class,
            CategorySeeder::class,
            InternshipSeeder::class,
            ApplicationSeeder::class,
        ]);
    }
}
