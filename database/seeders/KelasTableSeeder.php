<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kelas;
use Carbon\Carbon;

class KelasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $kelas = [
            [
                'nama_kelas' => 'X RPL 1',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'tingkat' => 'X',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'kode_kelas' => 'X-RPL-1',
                'guru_id' => null, // Akan diupdate nanti setelah user guru dibuat
                'kapasitas' => 36,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_kelas' => 'X RPL 2',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'tingkat' => 'X',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'kode_kelas' => 'X-RPL-2',
                'guru_id' => null, // Akan diupdate nanti setelah user guru dibuat
                'kapasitas' => 36,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_kelas' => 'XI RPL 1',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'tingkat' => 'XI',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'kode_kelas' => 'XI-RPL-1',
                'guru_id' => null, // Akan diupdate nanti setelah user guru dibuat
                'kapasitas' => 36,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_kelas' => 'XI RPL 2',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'tingkat' => 'XI',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'kode_kelas' => 'XI-RPL-2',
                'guru_id' => 2, // Pastikan ID guru ini ada di tabel users
                'kapasitas' => 36,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_kelas' => 'XII RPL 1',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'tingkat' => 'XII',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'kode_kelas' => 'XII-RPL-1',
                'guru_id' => 2, // Pastikan ID guru ini ada di tabel users
                'kapasitas' => 36,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_kelas' => 'XII RPL 2',
                'kompetensi_keahlian' => 'Rekayasa Perangkat Lunak',
                'tingkat' => 'XII',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'kode_kelas' => 'XII-RPL-2',
                'guru_id' => 2, // Pastikan ID guru ini ada di tabel users
                'kapasitas' => 36,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // Masukkan data ke database
        foreach ($kelas as $k) {
            // Cek apakah kelas sudah ada
            $existing = Kelas::where('nama_kelas', $k['nama_kelas'])->first();
            
            if (!$existing) {
                Kelas::create($k);
            }
        }
    }
}
