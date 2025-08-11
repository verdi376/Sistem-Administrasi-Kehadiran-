<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Seeding database...');
        
        // 1. Buat admin user terlebih dahulu
        $this->command->info('Creating admin users...');
        
        // Buat admin pertama
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
            $this->command->info('Admin user (admin@example.com) created successfully.');
        } else {
            $this->command->info('Admin user (admin@example.com) already exists.');
        }
        
        // Buat admin kedua
        if (!User::where('email', 'admin123@gmail.com')->exists()) {
            User::create([
                'name' => 'Admin Utama',
                'email' => 'admin123@gmail.com',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
            $this->command->info('Admin user (admin123@gmail.com) created successfully.');
        } else {
            $this->command->info('Admin user (admin123@gmail.com) already exists.');
        }
        
        // 2. Buat kelas (tanpa guru_id dulu)
        $this->command->info('Seeding kelas...');
        $this->call([
            KelasTableSeeder::class,
        ]);
        
        // 3. Seeder mata pelajaran
        $this->command->info('Seeding mata pelajaran...');
        $this->call([
            MapelTableSeeder::class,
        ]);
        
        // 4. Buat user guru dan siswa
        $this->command->info('Seeding users...');
        $this->call([
            UserSeeder::class,
        ]);
        
        // 5. Update kelas dengan guru_id yang sesuai
        $this->command->info('Updating kelas with guru_id...');
        // Cari guru dan update kelas
        $guru = \App\Models\User::where('role', 'guru')->first();
        if ($guru) {
            \App\Models\Kelas::query()->update(['guru_id' => $guru->id]);
            $this->command->info('Updated kelas with guru_id: ' . $guru->id);
        }
        
        // 6. Seeder lainnya
        $this->command->info('Seeding other data...');
        
        try {
            $this->call([
                AbsensiSeeder::class,
            ]);
            $this->command->info('Absensi seeder executed successfully.');
        } catch (\Exception $e) {
            $this->command->error('Error running AbsensiSeeder: ' . $e->getMessage());
        }
        
        $this->command->info('Database seeding completed successfully.');
    }
}
