<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Instansi;

class InstansiSeeder extends Seeder
{
    public function run(): void
    {
        $instansis = [
            ['nama_instansi' => 'Dinas Pendidikan', 'singkatan' => 'DISDIK'],
            ['nama_instansi' => 'Dinas Kesehatan', 'singkatan' => 'DINKES'],
            ['nama_instansi' => 'Satuan Polisi Pamong Praja', 'singkatan' => 'SATPOL PP'],
            ['nama_instansi' => 'Dinas Perhubungan', 'singkatan' => 'DISHUB'],
            ['nama_instansi' => 'Dinas Kependudukan dan Pencatatan Sipil', 'singkatan' => 'DISDUKCAPIL'],
            ['nama_instansi' => 'Dinas Pekerjaan Umum dan Penataan Ruang', 'singkatan' => 'PUPR'],
            ['nama_instansi' => 'Rumah Sakit Umum Daerah', 'singkatan' => 'RSUD'],
            ['nama_instansi' => 'Kementerian Agama', 'singkatan' => 'KEMENAG'],
        ];

        foreach ($instansis as $instansi) {
            // Menggunakan firstOrCreate agar tidak error duplikat jika di-seed 2x
            Instansi::firstOrCreate(
                ['nama_instansi' => $instansi['nama_instansi']],
                ['singkatan' => $instansi['singkatan']]
            );
        }
    }
}