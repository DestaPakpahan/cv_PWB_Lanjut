<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CVController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Desta',
            'title' => 'Mahasiswa Sistem Informasi',
            'contact' => [
                'phone' => '0812-xxxx-xxxx',
                'email' => 'desta@example.com',
                'instagram' => '@desta',
                'address' => 'Jl. Contoh No.1, Sarolangun'
            ],
            'about' => 'Sedang berkuliah di jurusan Sistem Informasi, Universitas Teknologi Yogyakarta.',
            'experiences' => [
                [
                    'year' => '2023',
                    'title' => 'Divisi Perkap Perayaan Natal UKK UTY',
                    'desc' => 'Bertanggung jawab atas persiapan perkap (perlengkapan acara): menyusun rundown, menyiapkan dekorasi, koordinasi logistik, pengaturan sound & lighting dasar, dan memastikan perlengkapan panggung serta konsumsi panitia.'
                ],
                [
                    'year' => '2024',
                    'title' => 'Operator Acara - Pelantikan Pengurus Mahasiswa Sarolangun Yogyakarta',
                    'desc' => 'Menjadi operator acara: setting sound system, pengaturan mikrofon, pengoperasian proyektor/slides, mengatur jalannya acara teknis, serta koordinasi teknis pemateri dan MC.'
                ],
                [
                    'year' => '2025',
                    'title' => 'Divisi Perkap - Pekan Olahraga UTY',
                    'desc' => 'Menyiapkan perlengkapan olahraga, koordinasi lapangan, menyediakan alat bantu administrasi pertandingan, membantu logistik atlet, dan memastikan kebutuhan perkap berjalan lancar selama event.'
                ],
            ],
            'skills' => [
                ['name' => 'Microsoft Word', 'value' => 90],
                ['name' => 'Microsoft Excel', 'value' => 80],
                ['name' => 'HTML', 'value' => 75],
                ['name' => 'PHP', 'value' => 70],
                ['name' => 'SQL', 'value' => 65],
            ],
            'softskills' => [
                ['name' => 'Bekerja sama tim', 'value' => 85],
                ['name' => 'Komunikasi', 'value' => 80],
                ['name' => 'Manajemen waktu', 'value' => 75],
                ['name' => 'Disiplin', 'value' => 85],
            ],
            'education' => [
                ['year' => '2010 - 2016', 'school' => 'SD Negeri 177/7 Pematang Kabau 1'],
                ['year' => '2016 - 2019', 'school' => 'SMP N 15 Sarolangun'],
                ['year' => '2019 - 2022', 'school' => 'SMA N 1 Sarolangun - IPA'],
                ['year' => '2023 - Sekarang', 'school' => 'Universitas Teknologi Yogyakarta - Sistem Informasi'],
            ],
        ];

        return view('cv.index', $data);
    }
}
