<?php

namespace Database\Seeders;

use App\Models\SkillType;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    
    public function run(): void
    {
        $data = [
            'Programming Languages & Frameworks' => [
                'Bahasa pemrograman dan framework yang dipakai.',
                [
                    'Python' => 'Analisis data, machine learning, dan computer vision.',
                    'Java' => 'Pemrograman berorientasi objek.',
                    'C++' => 'Dasar pemrograman dan struktur data.',
                    'JavaScript' => 'Pengembangan web, termasuk Node.js dan React.',
                    'Node.js' => 'Backend berbasis JavaScript.',
                    'React.js' => 'Antarmuka web berbasis komponen.',
                    'Laravel' => 'Framework PHP untuk aplikasi web dan REST API.',
                ],
            ],
            'Database Management' => [
                'Sistem basis data relasional dan NoSQL.',
                [
                    'MySQL' => 'Basis data relasional.',
                    'PostgreSQL' => 'Basis data relasional.',
                    'MongoDB' => 'Basis data NoSQL berbasis dokumen.',
                ],
            ],
            'Data Science & AI' => [
                'Pengolahan data dan kecerdasan buatan.',
                [
                    'Data Cleaning' => 'Menangani data kosong, duplikat, dan tidak konsisten.',
                    'Exploratory Data Analysis' => 'Menggali pola dan tren dari data.',
                    'Machine Learning' => 'Membangun dan mengevaluasi model prediktif.',
                    'Computer Vision' => 'Pengolahan citra dan super resolution.',
                    'Deep Learning' => 'Model jaringan saraf tiruan.',
                ],
            ],
            'Tools & Technologies' => [
                'Perangkat pendukung pengembangan.',
                [
                    'Git/GitHub' => 'Version control dan kerja tim.',
                    'Docker' => 'Containerization aplikasi.',
                    'Linux' => 'Sistem operasi dan command line.',
                    'Google Cloud Platform' => 'Layanan cloud.',
                    'Redis' => 'Penyimpanan data in-memory.',
                ],
            ],
        ];

        foreach ($data as $typeName => [$typeDescription, $skills]) {
            $type = SkillType::updateOrCreate(
                ['name' => $typeName],
                ['description' => $typeDescription]
            );

            foreach ($skills as $title => $synopsis) {
                $type->skills()->updateOrCreate(
                    ['title' => $title],
                    ['synopsis' => $synopsis]
                );
            }
        }
    }
}
