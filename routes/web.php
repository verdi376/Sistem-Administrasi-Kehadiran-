<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController as AdminMapelController;
use App\Http\Controllers\Guru\TugasController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuUtamaController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Siswa\PresensiSiswaController;
use App\Http\Controllers\Siswa\TugasSiswaController;
use App\Http\Controllers\Guru\MapelController as GuruMapelController;
use App\Http\Controllers\Siswa\MapelSiswaController;

// ==================== ROUTE DASAR ====================
Route::get('/', fn () => redirect('/login'));

// ==================== AUTH ====================
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Redirect berdasarkan role
Route::get('/redirect', function () {
    $user = auth()->user();
    
    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->hasRole('guru')) {
        return redirect()->route('guru.dashboard');
    } elseif ($user->hasRole('siswa')) {
        return redirect()->route('siswa.dashboard');
    }
    
    return redirect('/');
})->name('redirect');

// Registrasi Siswa
Route::middleware('guest')->group(function () {
    Route::get('/register/student', [\App\Http\Controllers\Auth\RegisterStudentController::class, 'create'])
        ->name('register.student.form');
    Route::post('/register/student', [\App\Http\Controllers\Auth\RegisterStudentController::class, 'store'])
        ->name('register.student');
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    
    // Menu Guru
    Route::get('/menu/guru', function () {
        return view('admin.menu.guru');
    })->name('menu.guru');
    
    // Menu Mapel
    Route::get('/menu/mapel', function () {
        return view('admin.menu.mapel');
    })->name('menu.mapel');
    
    // Guru Mapel
    Route::get('/guru/mapel', [GuruController::class, 'mapel'])->name('guru.mapel');
    
    // Mapel Guru
    Route::prefix('mapel')->group(function () {
        Route::get('/guru', [AdminMapelController::class, 'guru'])->name('mapel.guru');
        Route::get('/{mapel}/get-guru', [AdminMapelController::class, 'getGuru'])->name('mapel.get-guru');
        Route::put('/{mapel}/update-guru', [AdminMapelController::class, 'updateGuru'])->name('mapel.update-guru');
    });
    
    // Nilai Management
    Route::resource('nilai', \App\Http\Controllers\Admin\NilaiController::class);
    Route::get('get-siswa-by-kelas', [\App\Http\Controllers\Admin\NilaiController::class, 'getSiswaByKelas'])->name('get-siswa-by-kelas');
    
    // Resources
    Route::resource('guru', AdminGuruController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('kelas', KelasController::class)->parameters([
        'kelas' => 'kelas'
    ]);
    Route::resource('mapel', \App\Http\Controllers\MapelController::class);
    Route::resource('jadwal', \App\Http\Controllers\Admin\JadwalController::class);
    
    // Absensi
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AbsensiController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Admin\AbsensiController::class, 'store'])->name('store');
        Route::get('/export', [\App\Http\Controllers\Admin\AbsensiController::class, 'export'])->name('export');
        Route::get('/{absensi}/edit', [\App\Http\Controllers\Admin\AbsensiController::class, 'edit'])->name('edit');
        Route::put('/{absensi}', [\App\Http\Controllers\Admin\AbsensiController::class, 'update'])->name('update');
        Route::delete('/{absensi}', [\App\Http\Controllers\Admin\AbsensiController::class, 'destroy'])->name('destroy');
    });
    
    // User Management
    Route::resource('user', UserController::class);
});

// ==================== GURU ROUTES ====================
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'guru'])->name('dashboard');
    
    // Menu Utama
    Route::get('/menu-utama', [MenuUtamaController::class, 'guru'])->name('menu-utama');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'guru'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateGuru'])->name('profile.update');
    
    // Kelas
    Route::get('/kelas', [KelasController::class, 'indexGuru'])->name('kelas.index');
    Route::get('/kelas/{id}', [KelasController::class, 'showGuru'])->name('kelas.show');
    
    // Presensi
    Route::prefix('absensi')->name('absensi.')->group(function() {
        Route::get('/', [App\Http\Controllers\Guru\AbsensiController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Guru\AbsensiController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Guru\AbsensiController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\Guru\AbsensiController::class, 'show'])->name('show');
    });
    
    // Jadwal
    Route::get('/jadwal', [JadwalController::class, 'indexGuru'])->name('jadwal.index');
    
    // Absensi
    Route::resource('absensi', AbsensiController::class)->except(['edit', 'update']);
    Route::get('/absensi/rekap', [AbsensiController::class, 'rekap'])->name('absensi.rekap');
    Route::post('/absensi/{absensi}/close', [AbsensiController::class, 'close'])->name('absensi.close');
    
    // Tugas
    Route::prefix('tugas')->name('tugas.')->group(function () {
        // Basic CRUD
        Route::get('/', [TugasController::class, 'index'])->name('index');
        Route::get('/create', [TugasController::class, 'create'])->name('create');
        Route::post('/', [TugasController::class, 'store'])->name('store');
        
        // Task submissions - must come before {id} route
        Route::get('/pengumpulan', [TugasController::class, 'pengumpulan'])
            ->name('pengumpulan');
            
        // Grading
        Route::get('/pengumpulan/{id}/nilai', [TugasController::class, 'penilaianTugas'])
            ->name('penilaian');
        Route::put('/pengumpulan/{id}/nilai', [TugasController::class, 'updatePenilaian'])
            ->name('penilaian.update');
            
        // Show, edit, update, delete - must come after specific routes
        Route::get('/{id}', [TugasController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [TugasController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TugasController::class, 'update'])->name('update');
        Route::delete('/{id}', [TugasController::class, 'destroy'])->name('destroy');
        
        // File operations
        Route::delete('/{id}/file', [TugasController::class, 'deleteFile'])->name('delete-file');
        
        // Other routes
        Route::get('/daftar-penilaian', [TugasController::class, 'daftarPenilaian'])
            ->name('daftar-penilaian');
    });
    
    // Mata Pelajaran
    Route::prefix('mapel')->name('mapel.')->group(function () {
        Route::get('/', [MapelController::class, 'index'])->name('index');
        Route::get('/{id}', [MapelController::class, 'show'])->name('show');
    });
    
    // Nilai
    Route::get('/nilai', [NilaiController::class, 'indexGuru'])->name('nilai.index');
    Route::get('/nilai/create', [NilaiController::class, 'createGuru'])->name('nilai.create');
    Route::post('/nilai', [NilaiController::class, 'storeGuru'])->name('nilai.store');
    Route::get('/nilai/{id}/edit', [NilaiController::class, 'editGuru'])->name('nilai.edit');
    Route::put('/nilai/{id}', [NilaiController::class, 'updateGuru'])->name('nilai.update');
    Route::delete('/nilai/{id}', [NilaiController::class, 'destroyGuru'])->name('nilai.destroy');
});

// ==================== SISWA ROUTES ====================
use App\Http\Controllers\SiswaDashboardController;

Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    
    // Menu Utama
    Route::get('/menu-utama', [MenuUtamaController::class, 'siswa'])->name('menu-utama');
    
    // Jadwal
    Route::get('/jadwal', [SiswaController::class, 'jadwal'])->name('jadwal');
    Route::get('/jadwal/download', [SiswaController::class, 'downloadJadwal'])->name('jadwal.download');
    
    // Presensi
    Route::prefix('presensi')->name('presensi.')->group(function () {
        Route::get('/create', [PresensiSiswaController::class, 'create'])->name('create');
        Route::post('/', [PresensiSiswaController::class, 'store'])->name('store');
        Route::get('/riwayat', [PresensiSiswaController::class, 'riwayat'])->name('riwayat');
    });
    
    // Tugas
    Route::prefix('tugas')->name('tugas.')->group(function () {
        Route::get('/aktif', [TugasSiswaController::class, 'aktif'])->name('aktif');
        Route::get('/dikumpulkan', [TugasSiswaController::class, 'dikumpulkan'])->name('dikumpulkan');
        Route::get('/tenggat', [TugasSiswaController::class, 'tenggat'])->name('tenggat');
        Route::get('/{id}', [TugasSiswaController::class, 'show'])->name('detail');
        Route::get('/{id}/kumpulkan', [TugasSiswaController::class, 'kumpulkan'])->name('kumpulkan');
        Route::post('/{id}/kumpulkan', [TugasSiswaController::class, 'storePengumpulan'])->name('store-pengumpulan');
        Route::get('/riwayat', [TugasSiswaController::class, 'riwayat'])->name('riwayat');
    });
    
    // Mata Pelajaran
    Route::prefix('mapel')->name('mapel.')->group(function () {
        Route::get('/', [MapelSiswaController::class, 'index'])->name('index');
        Route::get('/{id}', [MapelSiswaController::class, 'show'])->name('show');
    });
    
    // Absensi (untuk kompatibilitas)
    Route::get('/absensi', [PresensiSiswaController::class, 'index'])->name('absensi.index');
    
    // Nilai
    Route::post('/absensi/masuk', [SiswaController::class, 'presensiMasuk'])->name('absensi.masuk');
});

// ==================== AUTH ROUTES ====================
require __DIR__.'/auth.php';

// ==================== PROFILE ROUTES ====================
Route::middleware('auth')->group(function () {
    // Hapus foto profil (harus didefinisikan sebelum route yang lain)
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.delete-photo');
    
    // Tampilan profil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil.show');
    
    // Edit profil
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Upload foto profil
    Route::post('/profile/photo', [ProfileController::class, 'update'])->name('profile.photo.update');
    
    // Hapus akun
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});