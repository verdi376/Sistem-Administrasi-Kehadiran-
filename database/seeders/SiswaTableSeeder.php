<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiswaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil kelas pertama sebagai default
        $kelas = Kelas::first();
        
        if (!$kelas) {
            $this->command->error('Tidak ada data kelas. Harap jalankan KelasTableSeeder terlebih dahulu.');
            return;
        }
        
        $now = Carbon::now();
        
        $siswas = [
            [
                'nis' => 'S001',
                'nama' => 'Ahmad Fauzi',
                'kelas_id' => $kelas->id,
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2007-01-15',
                'alamat' => 'Jl. Contoh No. 123, Jakarta',
                'email' => 'ahmad.fauzi@example.com',
                'no_telepon' => '081234567890',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nis' => 'S002',
                'nama' => 'Budi Santoso',
                'kelas_id' => $kelas->id,
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2007-03-20',
                'alamat' => 'Jl. Contoh No. 456, Bandung',
                'email' => 'budi.santoso@example.com',
                'no_telepon' => '081234567891',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nis' => 'S003',
                'nama' => 'Citra Dewi',
                'kelas_id' => $kelas->id,
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2007-05-10',
                'alamat' => 'Jl. Contoh No. 789, Surabaya',
                'email' => 'citra.dewi@example.com',
                'no_telepon' => '081234567892',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
        
        foreach ($siswas as $siswa) {
            // Cek apakah siswa sudah ada berdasarkan NIS
            $existing = Siswa::where('nis', $siswa['nis'])->first();
            
            if (!$existing) {
                // Buat user untuk siswa
                $user = User::create([
                    'name' => $siswa['nama'],
                    'email' => $siswa['email'],
                    'password' => Hash::make('password'), // Default password
                    'role' => 'siswa',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                
                // Set user_id pada data siswa
                $siswa['user_id'] = $user->id;
                
                // Buat data siswa
                Siswa::create($siswa);
                
                $this->command->info("Berhasil menambahkan siswa: {$siswa['nama']}");
            }
        }
    }
}
