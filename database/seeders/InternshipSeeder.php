<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Internship;
use Illuminate\Database\Seeder;

class InternshipSeeder extends Seeder
{
    /**
     * Mengisi 9 data lowongan magang realistis berbahasa Indonesia.
     */
    public function run(): void
    {
        $company1 = Company::where('name', 'PT Nusantara Teknologi Digital')->firstOrFail();
        $company2 = Company::where('name', 'CV Kreatif Karya Studio')->firstOrFail();

        $categories = Category::pluck('id', 'name');

        $internships = [
            [
                'company_id' => $company1->id,
                'category_id' => $categories['Software Development'],
                'title' => 'Backend Developer Intern (Laravel)',
                'description' => 'Membantu pengembangan REST API dan fitur portal web menggunakan Laravel dan PostgreSQL bersama tim engineering.',
                'location' => 'Jakarta Selatan (Hybrid)',
                'quota' => 3,
                'deadline' => now()->addDays(30)->toDateString(),
                'status' => 'open',
            ],
            [
                'company_id' => $company1->id,
                'category_id' => $categories['Software Development'],
                'title' => 'Frontend Web Developer Intern',
                'description' => 'Membangun antarmuka pengguna yang responsif dengan HTML, CSS, Bootstrap, dan JavaScript modern.',
                'location' => 'Jakarta Selatan (WFH)',
                'quota' => 2,
                'deadline' => now()->addDays(25)->toDateString(),
                'status' => 'open',
            ],
            [
                'company_id' => $company1->id,
                'category_id' => $categories['Data & AI'],
                'title' => 'Data Analyst Intern',
                'description' => 'Mengolah data operasional perusahaan menggunakan SQL dan Python serta menyusun laporan visualisasi mingguan.',
                'location' => 'Jakarta Selatan (Onsite)',
                'quota' => 2,
                'deadline' => now()->addDays(21)->toDateString(),
                'status' => 'open',
            ],
            [
                'company_id' => $company1->id,
                'category_id' => $categories['Network'],
                'title' => 'Network & IT Support Intern',
                'description' => 'Mendukung pemeliharaan jaringan kantor, konfigurasi router/switch dasar, serta troubleshooting perangkat kerja.',
                'location' => 'Jakarta Selatan (Onsite)',
                'quota' => 2,
                'deadline' => now()->addDays(18)->toDateString(),
                'status' => 'open',
            ],
            [
                'company_id' => $company1->id,
                'category_id' => $categories['Data & AI'],
                'title' => 'Machine Learning Intern',
                'description' => 'Melakukan eksplorasi model klasifikasi teks dan rekomendasi produk untuk layanan edukasi digital.',
                'location' => 'Remote',
                'quota' => 1,
                'deadline' => now()->subDays(3)->toDateString(),
                'status' => 'closed',
            ],
            [
                'company_id' => $company2->id,
                'category_id' => $categories['UI/UX Design'],
                'title' => 'UI/UX Designer Intern',
                'description' => 'Merancang wireframe, prototype interaktif di Figma, dan melakukan usability testing untuk aplikasi mobile klien.',
                'location' => 'Bandung (Hybrid)',
                'quota' => 2,
                'deadline' => now()->addDays(28)->toDateString(),
                'status' => 'open',
            ],
            [
                'company_id' => $company2->id,
                'category_id' => $categories['Digital Marketing'],
                'title' => 'Social Media & Content Strategist Intern',
                'description' => 'Menyusun kalender konten Instagram dan TikTok, menulis copywriting kampanye, serta memantau metrik engagement.',
                'location' => 'Bandung (Onsite)',
                'quota' => 3,
                'deadline' => now()->addDays(20)->toDateString(),
                'status' => 'open',
            ],
            [
                'company_id' => $company2->id,
                'category_id' => $categories['Digital Marketing'],
                'title' => 'SEO & Performance Marketing Intern',
                'description' => 'Melakukan riset kata kunci, optimasi artikel blog klien, dan analisis performa iklan digital.',
                'location' => 'Bandung (WFH)',
                'quota' => 2,
                'deadline' => now()->addDays(35)->toDateString(),
                'status' => 'open',
            ],
            [
                'company_id' => $company2->id,
                'category_id' => $categories['UI/UX Design'],
                'title' => 'Product Design & Design System Intern',
                'description' => 'Membantu dokumentasi komponen UI dan menjaga konsistensi tampilan antar halaman produk digital.',
                'location' => 'Bandung (Hybrid)',
                'quota' => 1,
                'deadline' => now()->addDays(14)->toDateString(),
                'status' => 'open',
            ],
        ];

        foreach ($internships as $item) {
            Internship::firstOrCreate(
                [
                    'company_id' => $item['company_id'],
                    'title' => $item['title'],
                ],
                $item
            );
        }
    }
}
