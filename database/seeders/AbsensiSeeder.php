<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua siswa yang memiliki kelas_id valid
        $siswas = User::where('role', 'siswa')
                     ->whereNotNull('kelas_id')
                     ->where('kelas_id', '>', 0)
                     ->get();
                     
        if ($siswas->isEmpty()) {
            $this->command->info('Tidak ada siswa dengan kelas yang valid. Pastikan UserSeeder dijalankan terlebih dahulu.');
            return;
        }
        
        // Generate data absensi untuk 30 hari terakhir
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();
        
        foreach ($siswas as $siswa) {
            $currentDate = $startDate->copy();
            
            while ($currentDate->lte($endDate)) {
                // Skip weekend (Sabtu dan Minggu)
                if (!$currentDate->isWeekend()) {
                    // Random status kehadiran (80% hadir, 10% izin, 5% sakit, 5% alpha)
                    $random = rand(1, 100);
                    
                    if ($random <= 80) {
                        $status = 'hadir';
                        $waktuMasuk = $currentDate->copy()->setTime(rand(6, 8), rand(0, 59), 0);
                        $waktuKeluar = $waktuMasuk->copy()->addHours(rand(6, 8))->addMinutes(rand(0, 59));
                    } elseif ($random <= 90) {
                        $status = 'izin';
                        $waktuMasuk = null;
                        $waktuKeluar = null;
                    } elseif ($random <= 95) {
                        $status = 'sakit';
                        $waktuMasuk = null;
                        $waktuKeluar = null;
                    } else {
                        $status = 'alpha';
                        $waktuMasuk = null;
                        $waktuKeluar = null;
                    }
                    
                    // Buat data absensi
                    Absensi::updateOrCreate(
                        [
                            'user_id' => $siswa->id,
                            'tanggal' => $currentDate->toDateString()
                        ],
                        [
                            'status' => $status,
                            'waktu_masuk' => $waktuMasuk,
                            'waktu_keluar' => $waktuKeluar,
                            'keterangan' => $status === 'izin' ? 'Ijin tidak masuk' : 
                                           ($status === 'sakit' ? 'Sakit' : ''),
                        ]
                    );
                }
                
                $currentDate->addDay();
            }
        }
    }
}
