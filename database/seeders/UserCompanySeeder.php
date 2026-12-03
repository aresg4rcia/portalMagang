<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserCompanySeeder extends Seeder
{
    /**
     * Mengisi data awal user (admin, perusahaan, mahasiswa) beserta profil perusahaan.
     */
    public function run(): void
    {
        // 1. Akun Admin Kampus
        User::firstOrCreate(
            ['email' => 'admin@internhub.test'],
            [
                'name' => 'Admin InternHub',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Akun Perusahaan Pertama + Profil Company
        $companyUser1 = User::firstOrCreate(
            ['email' => 'hr@nusantaratech.test'],
            [
                'name' => 'HR Nusantara Tech',
                'role' => 'perusahaan',
                'password' => Hash::make('password'),
            ]
        );

        Company::firstOrCreate(
            ['user_id' => $companyUser1->id],
            [
                'name' => 'PT Nusantara Teknologi Digital',
                'address' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'phone' => '021-5550101',
                'website' => 'https://nusantaratech.example.com',
                'description' => 'Perusahaan pengembang perangkat lunak dan solusi cloud untuk sektor pendidikan dan UMKM di Indonesia.',
            ]
        );

        // 3. Akun Perusahaan Kedua + Profil Company
        $companyUser2 = User::firstOrCreate(
            ['email' => 'hr@kreatifstudio.test'],
            [
                'name' => 'HR Kreatif Studio',
                'role' => 'perusahaan',
                'password' => Hash::make('password'),
            ]
        );

        Company::firstOrCreate(
            ['user_id' => $companyUser2->id],
            [
                'name' => 'CV Kreatif Karya Studio',
                'address' => 'Jl. Dago No. 88, Bandung',
                'phone' => '022-4200202',
                'website' => 'https://kreatifstudio.example.com',
                'description' => 'Agensi digital yang berfokus pada desain produk UI/UX, branding, dan pemasaran digital.',
            ]
        );

        // 4. Tiga Akun Mahasiswa
        $students = [
            ['name' => 'Budi Santoso', 'email' => 'budi@student.test'],
            ['name' => 'Siti Aminah', 'email' => 'siti@student.test'],
            ['name' => 'Andi Pratama', 'email' => 'andi@student.test'],
        ];

        foreach ($students as $student) {
            User::firstOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'role' => 'mahasiswa',
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}
