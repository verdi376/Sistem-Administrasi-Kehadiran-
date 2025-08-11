<?php

namespace Database\Seeders;

use App\Models\Mapel;
use Illuminate\Database\Seeder;

class MapelTableSeeder extends Seeder
{
    public function run()
    {
        $mapels = [
            [
                'kode_mapel' => 'MTK', 
                'nama_mapel' => 'Matematika', 
                'singkatan' => 'MTK',
                'jenis' => 'Umum', 
                'kkm' => 75,
                'durasi_jam' => 4,
                'deskripsi' => 'Mata pelajaran matematika'
            ],
            [
                'kode_mapel' => 'BIN', 
                'nama_mapel' => 'Bahasa Indonesia', 
                'singkatan' => 'B. Indo',
                'jenis' => 'Umum', 
                'kkm' => 75,
                'durasi_jam' => 4,
                'deskripsi' => 'Mata pelajaran bahasa Indonesia'
            ],
            [
                'kode_mapel' => 'BIG', 
                'nama_mapel' => 'Bahasa Inggris', 
                'singkatan' => 'B. Ing',
                'jenis' => 'Umum', 
                'kkm' => 75,
                'durasi_jam' => 4,
                'deskripsi' => 'Mata pelajaran bahasa Inggris'
            ],
            [
                'kode_mapel' => 'FIS', 
                'nama_mapel' => 'Fisika', 
                'singkatan' => 'Fisika',
                'jenis' => 'Umum', 
                'kkm' => 75,
                'durasi_jam' => 4,
                'deskripsi' => 'Mata pelajaran fisika'
            ],
            [
                'kode_mapel' => 'KIM', 
                'nama_mapel' => 'Kimia', 
                'singkatan' => 'Kimia',
                'jenis' => 'Umum', 
                'kkm' => 75,
                'durasi_jam' => 4,
                'deskripsi' => 'Mata pelajaran kimia'
            ],
            [
                'kode_mapel' => 'BIO', 
                'nama_mapel' => 'Biologi', 
                'singkatan' => 'Biologi',
                'jenis' => 'Umum', 
                'kkm' => 75,
                'durasi_jam' => 4,
                'deskripsi' => 'Mata pelajaran biologi'
            ],
            [
                'kode_mapel' => 'PJOK', 
                'nama_mapel' => 'Pendidikan Jasmani, Olahraga dan Kesehatan', 
                'singkatan' => 'PJOK',
                'jenis' => 'Kejuruan', 
                'kkm' => 75,
                'durasi_jam' => 2,
                'deskripsi' => 'Mata pelajaran PJOK'
            ],
            [
                'kode_mapel' => 'PKN', 
                'nama_mapel' => 'Pendidikan Kewarganegaraan', 
                'singkatan' => 'PKN',
                'jenis' => 'Umum', 
                'kkm' => 75,
                'durasi_jam' => 2,
                'deskripsi' => 'Mata pelajaran PKN'
            ],
            [
                'kode_mapel' => 'SENI', 
                'nama_mapel' => 'Seni Budaya', 
                'singkatan' => 'Seni',
                'jenis' => 'Kejuruan', 
                'kkm' => 75,
                'durasi_jam' => 2,
                'deskripsi' => 'Mata pelajaran seni budaya'
            ],
            [
                'kode_mapel' => 'PRAKARYA', 
                'nama_mapel' => 'Prakarya dan Kewirausahaan', 
                'singkatan' => 'Prakarya',
                'jenis' => 'Kejuruan', 
                'kkm' => 75,
                'durasi_jam' => 2,
                'deskripsi' => 'Mata pelajaran prakarya'
            ]
        ];

        foreach ($mapels as $mapel) {
            Mapel::create($mapel);
        }
    }
}
