<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Mapel;
use App\Models\Kelas;
use Carbon\Carbon;

class PresensiSiswaController extends Controller
{
    /**
     * Menampilkan form untuk mengisi presensi
     */
    public function create()
    {
        // Ambil data mapel yang aktif hari ini untuk siswa
        $hariIni = strtolower(Carbon::now()->isoFormat('dddd'));
        
        // Dapatkan kelas siswa yang sedang login
        $siswa = auth()->user();
        $kelasId = $siswa->kelas_id; // Asumsikan ada relasi kelas di model User
        
        // Query untuk mendapatkan mapel yang memiliki jadwal hari ini untuk kelas siswa
        $mapelHariIni = Mapel::whereHas('jadwals', function($query) use ($hariIni, $kelasId) {
            $query->where('hari', $hariIni)
                  ->where('kelas_id', $kelasId);
        })
        ->with(['gurus', 'kelas']) // Perhatikan penyesuaian relasi
        ->get()
        ->map(function($mapel) {
            // Ambil guru pertama yang mengajar mapel ini
            $mapel->guru = $mapel->gurus->first();
            return $mapel;
        });

        return view('siswa.presensi.create', [
            'title' => 'Isi Presensi',
            'mapelHariIni' => $mapelHariIni,
            'tanggal' => Carbon::now()->isoFormat('dddd, D MMMM YYYY'),
        ]);
    }

    /**
     * Menyimpan data presensi
     */
    public function store(Request $request)
    {
        $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'kehadiran' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Cek apakah sudah pernah mengisi presensi untuk mapel ini hari ini
        $presensiHariIni = Absensi::where('user_id', auth()->id())
            ->where('mapel_id', $request->mapel_id)
            ->whereDate('created_at', Carbon::today())
            ->first();

        if ($presensiHariIni) {
            return redirect()->back()->with('error', 'Anda sudah mengisi presensi untuk mata pelajaran ini hari ini.');
        }

        // Simpan presensi
        Absensi::create([
            'user_id' => auth()->id(),
            'mapel_id' => $request->mapel_id,
            'status' => $request->kehadiran,
            'keterangan' => $request->keterangan,
            'tanggal' => Carbon::now(),
        ]);

        return redirect()->route('siswa.presensi.riwayat')
            ->with('success', 'Presensi berhasil disimpan.');
    }

    /**
     * Menampilkan riwayat presensi siswa
     */
    public function riwayat()
    {
        $riwayat = Absensi::where('user_id', auth()->id())
            ->with('mapel')
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('siswa.presensi.riwayat', [
            'title' => 'Riwayat Presensi',
            'riwayat' => $riwayat,
        ]);
    }
}
