<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = User::where('role', 'siswa')->with('kelas')->latest()->paginate(10);
        return view('admin.siswa.index', compact('siswas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nisn' => 'required|unique:users,nisn',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:20',
            'alamat' => 'required|string',
            'telepon' => 'nullable|string|max:20',
            'nama_ayah' => 'required|string|max:100',
            'pekerjaan_ayah' => 'required|string|max:50',
            'nama_ibu' => 'required|string|max:100',
            'pekerjaan_ibu' => 'required|string|max:50',
        ]);

        try {
            // Buat user baru dengan role siswa
            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = Hash::make($validated['password']);
            $user->role = 'siswa';
            
            // Isi data siswa
            $user->nisn = $validated['nisn'];
            $user->tempat_lahir = $validated['tempat_lahir'];
            $user->tanggal_lahir = $validated['tanggal_lahir'];
            $user->jenis_kelamin = $validated['jenis_kelamin'];
            $user->agama = $validated['agama'];
            $user->alamat = $validated['alamat'];
            $user->telepon = $validated['telepon'] ?? null;
            $user->nama_ayah = $validated['nama_ayah'];
            $user->pekerjaan_ayah = $validated['pekerjaan_ayah'];
            $user->nama_ibu = $validated['nama_ibu'];
            $user->pekerjaan_ibu = $validated['pekerjaan_ibu'];
            
            $user->save();

            return redirect()->route('admin.siswa.index')
                ->with('success', 'Data siswa berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $siswa = User::where('role', 'siswa')->findOrFail($id);
        $kelas = Kelas::all();
        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $user = User::where('role', 'siswa')->findOrFail($id);
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:20',
            'alamat' => 'required|string',
            'telepon' => 'nullable|string|max:20',
            'nama_ayah' => 'required|string|max:100',
            'pekerjaan_ayah' => 'required|string|max:50',
            'nama_ibu' => 'required|string|max:100',
            'pekerjaan_ibu' => 'required|string|max:50',
        ];
        
        // Validasi NISN jika berubah
        if ($request->nisn != $user->nisn) {
            $rules['nisn'] = 'required|unique:users,nisn';
        }
        
        // Validasi password jika diisi
        if ($request->filled('password')) {
            $rules['password'] = 'min:8|confirmed';
        }
        
        $validated = $request->validate($rules);

        try {
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            
            // Update password jika diisi
            if (isset($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }
            
            // Update data siswa
            $user->nisn = $validated['nisn'] ?? $user->nisn;
            $user->tempat_lahir = $validated['tempat_lahir'];
            $user->tanggal_lahir = $validated['tanggal_lahir'];
            $user->jenis_kelamin = $validated['jenis_kelamin'];
            $user->agama = $validated['agama'];
            $user->alamat = $validated['alamat'];
            $user->telepon = $validated['telepon'] ?? null;
            $user->nama_ayah = $validated['nama_ayah'];
            $user->pekerjaan_ayah = $validated['pekerjaan_ayah'];
            $user->nama_ibu = $validated['nama_ibu'];
            $user->pekerjaan_ibu = $validated['pekerjaan_ibu'];
            
            $user->save();

            return redirect()->route('admin.siswa.index')
                ->with('success', 'Data siswa berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::where('role', 'siswa')->findOrFail($id);
            $user->delete();
            
            return redirect()->route('admin.siswa.index')
                ->with('success', 'Data siswa berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan halaman jadwal siswa
     */
    public function jadwal()
    {
        $user = auth()->user();
        $periode = 'Semester Genap 2024/2025';
        $jadwals = $user->kelas ? $user->kelas->jadwals()->with(['mapel', 'guru', 'kelas'])->get() : collect();
        return view('siswa.jadwal', compact('jadwals', 'periode'));
    }

    /**
     * Download jadwal siswa (dummy)
     */
    public function downloadJadwal()
    {
        // Fitur download bisa dikembangkan (PDF/Excel)
        return redirect()->back()->with('info', 'Fitur download jadwal belum diimplementasikan.');
    }

    /**
     * Halaman absensi siswa
     */
    public function absensi()
    {
        $user = auth()->user();
        $absensiStatus = 'buka'; // Default status buka, bisa diambil dari settingan
        $today = now()->toDateString();
        
        // Cek apakah sudah absen hari ini
        $sudahAbsen = $user->absensis()
            ->whereDate('tanggal', $today)
            ->exists();
            
        // Ambil riwayat absensi 7 hari terakhir
        $riwayatAbsensi = $user->absensis()
            ->whereDate('tanggal', '<=', $today)
            ->orderBy('tanggal', 'desc')
            ->take(7)
            ->get();
            
        return view('siswa.absensi', compact('absensiStatus', 'sudahAbsen', 'riwayatAbsensi'));
    }

    /**
     * Proses presensi masuk siswa
     */
    public function presensiMasuk(Request $request)
    {
        $user = auth()->user();
        $today = now()->toDateString();
        
        // Cek apakah sudah absen hari ini
        $sudahAbsen = $user->absensis()
            ->whereDate('tanggal', $today)
            ->exists();
            
        if ($sudahAbsen) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi hari ini');
        }
        
        // Simpan presensi ke tabel absensi
        $user->absensis()->create([
            'tanggal' => $today,
            'waktu_masuk' => now()->toTimeString(),
            'status' => 'hadir',
            'keterangan' => 'Absensi masuk via web'
        ]);
        
        return redirect()->back()->with('success', 'Absensi berhasil dicatat');
    }
}
