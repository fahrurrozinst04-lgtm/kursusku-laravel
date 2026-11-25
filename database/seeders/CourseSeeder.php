<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['WEB-101', 'Web Dasar', 300000, 25, 'open'],
            ['PHP-101', 'PHP Fundamental', 400000, 25, 'open'],
            ['LRV-101', 'Laravel Dasar', 500000, 20, 'open'],
            ['SQL-101', 'MySQL Dasar', 350000, 30, 'open'],
            ['UI-101', 'Bootstrap UI', 300000, 25, 'draft'],
            ['JS-101', 'JavaScript Dasar', 400000, 20, 'open'],
            ['AJAX-101', 'jQuery dan Ajax', 450000, 20, 'draft'],
            ['API-101', 'REST API Dasar', 550000, 18, 'closed'],
            ['WEB-201', 'HTML5 dan CSS3 Lanjutan', 350000, 25, 'open'],
            ['WEB-202', 'Pengembangan Web Modern', 550000, 20, 'open'],
            ['PHP-201', 'Pemrograman PHP OOP', 450000, 22, 'open'],
            ['LRV-201', 'Laravel Eloquent dan Relasi', 600000, 20, 'open'],
            ['LRV-202', 'Laravel Blade dan Komponen', 500000, 20, 'open'],
            ['SQL-201', 'Optimasi Query MySQL', 450000, 18, 'open'],
            ['GIT-101', 'Git dan GitHub Kolaborasi', 250000, 30, 'open'],
            ['SEC-101', 'Keamanan Aplikasi Web', 600000, 15, 'open'],
            ['TST-101', 'Pengujian Perangkat Lunak', 400000, 20, 'open'],
            ['UI-201', 'Desain Responsif Mobile First', 350000, 24, 'closed'],
            ['JS-201', 'JavaScript ES6 Lanjutan', 475000, 20, 'closed'],
            ['API-201', 'Integrasi Payment Gateway', 650000, 15, 'closed'],
            ['DEV-101', 'Deployment Laravel di VPS', 600000, 16, 'closed'],
            ['LRV-301', 'Laravel Testing dan Debugging', 575000, 18, 'draft'],
            ['ALG-101', 'Algoritma dan Struktur Data', 350000, 30, 'draft'],
            ['PRJ-101', 'Capstone Proyek Web Fullstack', 750000, 15, 'draft'],
        ];

        foreach ($courses as $i => $item) {
            Course::updateOrCreate(
                ['code' => $item[0]],
                [
                    'name' => $item[1],
                    'description' => 'Materi praktik terstruktur pada platform KursusKu.',
                    'fee' => $item[2],
                    'quota' => $item[3],
                    'start_date' => now()->addDays(7 + ($i * 5))->toDateString(),
                    'status' => $item[4],
                ]
            );
        }
    }
}
