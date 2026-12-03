<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Internship;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * Mengisi beberapa data contoh lamaran magang dari mahasiswa.
     */
    public function run(): void
    {
        $budi = User::where('email', 'budi@student.test')->firstOrFail();
        $siti = User::where('email', 'siti@student.test')->firstOrFail();
        $andi = User::where('email', 'andi@student.test')->firstOrFail();

        $backend = Internship::where('title', 'Backend Developer Intern (Laravel)')->firstOrFail();
        $dataAnalyst = Internship::where('title', 'Data Analyst Intern')->firstOrFail();
        $uiux = Internship::where('title', 'UI/UX Designer Intern')->firstOrFail();
        $socmed = Internship::where('title', 'Social Media & Content Strategist Intern')->firstOrFail();
        $network = Internship::where('title', 'Network & IT Support Intern')->firstOrFail();

        $applications = [
            [
                'internship_id' => $backend->id,
                'user_id' => $budi->id,
                'cv_path' => 'cv/budi-santoso.pdf',
                'cover_letter' => 'Saya mahasiswa semester 5 yang terbiasa membangun proyek kuliah menggunakan Laravel dan PostgreSQL.',
                'status' => 'diproses',
            ],
            [
                'internship_id' => $dataAnalyst->id,
                'user_id' => $budi->id,
                'cv_path' => 'cv/budi-santoso.pdf',
                'cover_letter' => 'Saya tertarik mendalami pengolahan data menggunakan SQL dan Python selama masa magang.',
                'status' => 'dikirim',
            ],
            [
                'internship_id' => $uiux->id,
                'user_id' => $siti->id,
                'cv_path' => 'cv/siti-aminah.pdf',
                'cover_letter' => 'Saya memiliki portofolio desain antarmuka aplikasi kampus menggunakan Figma dan siap belajar lebih lanjut.',
                'status' => 'diterima',
            ],
            [
                'internship_id' => $socmed->id,
                'user_id' => $siti->id,
                'cv_path' => 'cv/siti-aminah.pdf',
                'cover_letter' => 'Saya aktif mengelola media sosial himpunan mahasiswa dan senang membuat konten kreatif.',
                'status' => 'dikirim',
            ],
            [
                'internship_id' => $network->id,
                'user_id' => $andi->id,
                'cv_path' => 'cv/andi-pratama.pdf',
                'cover_letter' => 'Saya memiliki dasar konfigurasi jaringan TCP/IP serta pengalaman praktikum administrasi jaringan.',
                'status' => 'ditolak',
            ],
        ];

        foreach ($applications as $app) {
            Application::firstOrCreate(
                [
                    'internship_id' => $app['internship_id'],
                    'user_id' => $app['user_id'],
                ],
                $app
            );
        }
    }
}
