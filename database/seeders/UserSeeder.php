<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat admin jika belum ada
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
                'role' => 'admin',
            ]);
        }

        // Buat guru jika belum ada
        if (!User::where('email', 'guru1@example.com')->exists()) {
            $guru = User::create([
                'name' => 'Guru 1',
                'email' => 'guru1@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'remember_token' => Str::random(10),
                'role' => 'guru',
            ]);
        } else {
            $guru = User::where('email', 'guru1@example.com')->first();
        }

        // Buat beberapa siswa jika belum ada
        for ($i = 1; $i <= 5; $i++) {
            $email = 'siswa' . $i . '@example.com';
            if (!User::where('email', $email)->exists()) {
                User::create([
                    'name' => 'Siswa ' . $i,
                    'email' => $email,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                    'remember_token' => Str::random(10),
                    'role' => 'siswa',
                    'jenis_kelamin' => $i % 2 == 0 ? 'Laki-laki' : 'Perempuan',
                    'tanggal_lahir' => now()->subYears(rand(15, 18))->format('Y-m-d'),
                    'alamat' => 'Alamat siswa ' . $i,
                    'telepon' => '0812345678' . $i,
                    'agama' => 'Islam',
                    'kelas_id' => ($i % 4) + 1, // Menetapkan kelas_id antara 1-4
                    'hobi' => 'Membaca',
                    'asal_sekolah' => 'SMP Negeri ' . $i,
                    'pengalaman_organisasi' => 'OSIS, Pramuka',
                    'nama_ayah' => 'Ayah Siswa ' . $i,
                    'pekerjaan_ayah' => 'PNS',
                    'nama_ibu' => 'Ibu Siswa ' . $i,
                    'pekerjaan_ibu' => 'Ibu Rumah Tangga',
                    'alamat_ortu' => 'Alamat orang tua siswa ' . $i,
                    'telepon_ortu' => '0812345678' . ($i + 10),
                ]);
            }
        }
    }
}
