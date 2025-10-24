<?php

namespace App\Http\Controllers;

class CVController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Desta Agustriani Pakpahan',
            'title' => 'Mahasiswa Sistem Informasi',
            'contact' => [
                ['icon' => '📞', 'text' => '081234567890'],
                ['icon' => '✉️', 'text' => 'destapakpahan2@gmail.com'],
                ['icon' => '📍', 'text' => 'Sleman Yogyakarta'],
                ['icon' => '📷', 'text' => 'd.3ani_'],
            ],
            'about' => ' Sedang berkuliah di jurusan Sistem Informasi di Universitas Teknologi Yogyakarta , 
            dengan minat besar terhadap pengembangan sistem berbasis web dan manajemen data. 
            Memiliki kemampuan analisis, komunikasi, serta kerja sama tim yang baik. 
            Berfokus pada pengembangan solusi digital yang efisien dan user-friendly. 
            Terbiasa menggunakan berbagai teknologi seperti HTML, PHP, dan SQL 
            untuk membangun aplikasi yang terstruktur dan fungsional. 
            Berkomitmen untuk terus belajar dan mengembangkan keterampilan di bidang teknologi informasi 
            guna memberikan kontribusi nyata bagi organisasi atau proyek yang dijalankan.
',
            'experiences' => [
                [
                    'year' => '2023',
                    'title' => 'Divisi Perkap - Perayaan Natal UKK UTY',
                    'desc' => 'Menyiapkan perlengkapan, dekorasi, logistik, dan kebutuhan teknis acara.'
                ],
                [
                    'year' => '2024',
                    'title' => 'Operator Acara - Pelantikan Mahasiswa Sarolangun Yogyakarta',
                    'desc' => 'Mengoperasikan perangkat audio-visual, slide, dan koordinasi teknis MC serta panitia.'
                ],
                [
                    'year' => '2025',
                    'title' => 'Divisi Perkap - Pekan Olahraga UTY',
                    'desc' => 'Menyiapkan alat olahraga, logistik peserta, dan pengaturan perlengkapan lapangan.'
                ],
            ],
            'skills' => [
                ['icon' => '💻', 'name' => 'Microsoft Word', 'value' => 90],
                ['icon' => '📊', 'name' => 'Microsoft Excel', 'value' => 80],
                ['icon' => '🌐', 'name' => 'HTML', 'value' => 85],
                ['icon' => '🐘', 'name' => 'PHP', 'value' => 75],
                ['icon' => '🗄️', 'name' => 'SQL', 'value' => 70],
            ],
            'softskills' => [
                ['name' => 'Kerjasama Tim', 'value' => 90],
                ['name' => 'Komunikasi', 'value' => 85],
                ['name' => 'Manajemen Waktu', 'value' => 80],
                ['name' => 'Disiplin', 'value' => 85],
            ],
            'education' => [
                ['year' => '2010 - 2016', 'school' => 'SD Negeri 177/7 Pematang Kabau 1'],
                ['year' => '2016 - 2019', 'school' => 'SMP Negeri 15 Sarolangun'],
                ['year' => '2019 - 2022', 'school' => 'SMA Negeri 1 Sarolangun - IPA'],
                ['year' => '2023 - Sekarang', 'school' => 'Universitas Teknologi Yogyakarta - Sistem Informasi'],
            ],
        ];

        return view('cv.index', $data);
    }
}
