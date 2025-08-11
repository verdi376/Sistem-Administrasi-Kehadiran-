<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Mapel;
use App\Models\Kelas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TugasSiswaController extends Controller
{
    /**
     * Menampilkan daftar tugas aktif untuk siswa
     */
    public function aktif()
    {
        $user = Auth::user();
        $now = Carbon::now();
        
        // Ambil tugas yang aktif (masih dalam batas waktu)
        $tugasAktif = Tugas::where('kelas_id', $user->kelas_id)
            ->where('tanggal_mulai', '<=', $now)
            ->where('tanggal_selesai', '>=', $now)
            ->with(['mapel', 'kelas'])
            ->orderBy('tanggal_selesai', 'asc')
            ->paginate(10);

        return view('siswa.tugas.aktif', [
            'title' => 'Tugas Aktif',
            'tugasAktif' => $tugasAktif,
            'now' => $now
        ]);
    }

    /**
     * Menampilkan tugas yang mendekati tenggat waktu
     */
    public function tenggat()
    {
        $user = Auth::user();
        $now = Carbon::now();
        $tenggat = $now->copy()->addDays(3); // Tugas yang akan berakhir dalam 3 hari ke depan
        
        // Ambil tugas yang mendekati tenggat waktu
        $tugasTenggat = Tugas::where('kelas_id', $user->kelas_id)
            ->where('tanggal_selesai', '>=', $now)
            ->where('tanggal_selesai', '<=', $tenggat)
            ->with(['mapel', 'kelas'])
            ->orderBy('tanggal_selesai', 'asc')
            ->paginate(10);
            
        // Hitung statistik
        $totalTenggat = $tugasTenggat->total();
        $terdekat = $tugasTenggat->first();
        $waktuTersisa = $terdekat ? now()->diffInHours($terdekat->tanggal_selesai, false) : null;
        
        return view('siswa.tugas.tenggat', [
            'title' => 'Tugas Mendekati Tenggat Waktu',
            'tugasTenggat' => $tugasTenggat,
            'now' => $now,
            'totalTenggat' => $totalTenggat,
            'waktuTersisa' => $waktuTersisa
        ]);
    }
    
    /**
     * Menampilkan detail tugas
     */
    public function show($id)
    {
        $tugas = Tugas::with(['mapel', 'kelas'])
            ->findOrFail($id);

        return view('siswa.tugas.detail', [
            'title' => 'Detail Tugas',
            'tugas' => $tugas
        ]);
    }

    /**
     * Menampilkan form pengumpulan tugas
     */
    public function kumpulkan($id)
    {
        $tugas = Tugas::findOrFail($id);
        
        // Cek apakah sudah mengumpulkan
        $pengumpulan = $tugas->pengumpulan()
            ->where('user_id', Auth::id())
            ->first();

        return view('siswa.tugas.kumpulkan', [
            'title' => 'Kumpulkan Tugas',
            'tugas' => $tugas,
            'pengumpulan' => $pengumpulan
        ]);
    }

    /**
     * Menyimpan pengumpulan tugas
     */
    public function storePengumpulan(Request $request, $id)
    {
        $request->validate([
            'file_tugas' => 'required|file|mimes:pdf,doc,docx,zip,rar|max:10240',
            'keterangan' => 'nullable|string|max:1000'
        ]);

        $tugas = Tugas::findOrFail($id);
        $user = Auth::user();
        
        // Cek apakah sudah melewati batas waktu
        if (now() > $tugas->tanggal_selesai) {
            return back()->with('error', 'Batas waktu pengumpulan telah berakhir');
        }

        try {
            // Upload file
            $file = $request->file('file_tugas');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('pengumpulan_tugas', $fileName, 'public');
            
            // Cek apakah sudah pernah mengumpulkan
            $pengumpulan = $tugas->pengumpulan()
                ->where('user_id', $user->id)
                ->first();

            if ($pengumpulan) {
                // Hapus file lama jika ada
                if ($pengumpulan->file_path && Storage::disk('public')->exists($pengumpulan->file_path)) {
                    Storage::disk('public')->delete($pengumpulan->file_path);
                }
                
                // Update pengumpulan yang sudah ada
                $pengumpulan->update([
                    'file_path' => $filePath,
                    'file_name' => $file->getClientOriginalName(),
                    'keterangan' => $request->keterangan,
                    'waktu_pengumpulan' => now(),
                    'status' => now() > $tugas->tanggal_selesai ? 'terlambat' : 'terkirim',
                    'nilai' => null, // Reset nilai jika mengedit pengumpulan
                    'catatan_guru' => null,
                    'dikoreksi_pada' => null
                ]);
                
                $message = 'Pengumpulan tugas berhasil diperbarui';
            } else {
                // Buat pengumpulan baru
                $tugas->pengumpulan()->create([
                    'user_id' => $user->id,
                    'file_path' => $filePath,
                    'file_name' => $file->getClientOriginalName(),
                    'keterangan' => $request->keterangan,
                    'waktu_pengumpulan' => now(),
                    'status' => now() > $tugas->tanggal_selesai ? 'terlambat' : 'terkirim'
                ]);
                
                $message = 'Tugas berhasil dikumpulkan';
            }

            return redirect()->route('siswa.tugas.riwayat')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            \Log::error('Error saat mengumpulkan tugas: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengumpulkan tugas: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menampilkan daftar tugas yang sudah dikumpulkan
     */
    public function dikumpulkan()
    {
        $user = Auth::user();
        $now = Carbon::now();
        
        // Ambil tugas yang sudah dikumpulkan oleh siswa
        $pengumpulan = $user->pengumpulanTugas()
            ->with([
                'tugas' => function($query) {
                    $query->withTrashed()
                        ->with(['mapel', 'kelas']);
                }
            ])
            ->orderBy('waktu_pengumpulan', 'desc')
            ->paginate(10);
            
        // Hitung statistik
        $totalDikumpulkan = $pengumpulan->total();
        $tepatWaktu = $user->pengumpulanTugas()
            ->where('status', 'terkirim')
            ->count();
        $terlambat = $user->pengumpulanTugas()
            ->where('status', 'terlambat')
            ->count();
        
        return view('siswa.tugas.dikumpulkan', [
            'title' => 'Tugas Dikumpulkan',
            'pengumpulan' => $pengumpulan,
            'statistik' => [
                'total' => $totalDikumpulkan,
                'tepat_waktu' => $tepatWaktu,
                'terlambat' => $terlambat
            ],
            'now' => $now
        ]);
    }
    
    /**
     * Menampilkan riwayat pengumpulan tugas
     */
    public function riwayat()
    {
        $user = Auth::user();
        
        // Query dasar untuk pengumpulan tugas
        $query = $user->pengumpulanTugas()
            ->with([
                'tugas' => function($query) {
                    $query->withTrashed();
                },
                'tugas.mapel' => function($query) {
                    $query->withTrashed();
                },
                'tugas.kelas' => function($query) {
                    $query->withTrashed();
                }
            ]);
        
        // Filter berdasarkan status
        if ($request->has('status') && in_array($request->status, ['terkirim', 'terlambat'])) {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan mata pelajaran
        if ($request->has('mapel') && $request->mapel != '') {
            $query->whereHas('tugas', function($q) use ($request) {
                $q->where('mapel_id', $request->mapel);
            });
        }
        
        // Urutkan berdasarkan waktu pengumpulan terbaru
        $pengumpulan = $query->orderBy('waktu_pengumpulan', 'desc')
            ->paginate(10)
            ->withQueryString();
        
        // Hitung statistik
        $totalTugas = $user->pengumpulanTugas()->count();
        $terkirimTepatWaktu = $user->pengumpulanTugas()->where('status', 'terkirim')->count();
        $terlambat = $user->pengumpulanTugas()->where('status', 'terlambat')->count();
        $sudahDinilai = $user->pengumpulanTugas()->whereNotNull('nilai')->count();
        
        // Daftar mapel untuk filter dropdown
        $mapelList = [];
        $pengumpulanMapel = $user->pengumpulanTugas()
            ->with(['tugas.mapel'])
            ->get()
            ->pluck('tugas.mapel')
            ->filter();
            
        if ($pengumpulanMapel->isNotEmpty()) {
            $mapelList = $pengumpulanMapel
                ->unique('id')
                ->pluck('nama', 'id')
                ->sort()
                ->toArray();
        }

        return view('siswa.tugas.riwayat', [
            'title' => 'Riwayat Tugas',
            'pengumpulan' => $pengumpulan,
            'statistik' => [
                'total' => $totalTugas,
                'tepat_waktu' => $terkirimTepatWaktu,
                'terlambat' => $terlambat,
                'sudah_dinilai' => $sudahDinilai,
                'belum_dinilai' => $totalTugas - $sudahDinilai
            ],
            'mapelList' => $mapelList
        ]);
    }
}
