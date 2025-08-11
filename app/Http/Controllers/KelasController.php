<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelas = Kelas::with(['waliKelas'])
            ->withCount('siswas')
            ->orderBy('tingkat')
            ->orderBy('jurusan')
            ->orderBy('nama_kelas')
            ->get();

        // Group by tingkat
        $kelasByTingkat = $kelas->groupBy('tingkat');

        return view('admin.kelas.index', compact('kelasByTingkat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $waliKelas = User::where('role', 'guru')->get();
        $tingkat = ['X', 'XI', 'XII'];
        $jurusan = ['IPA', 'IPS', 'Bahasa', 'Agama', 'Umum'];
        
        return view('admin.kelas.create', compact('waliKelas', 'tingkat', 'jurusan'));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tingkat' => 'required|string|max:10',
            'jurusan' => 'required|string|max:50',
            'nama_kelas' => 'required|string|max:1',
            'wali_kelas' => 'required|exists:users,id',
            'kapasitas' => 'required|integer|min:1|max:40',
        ]);

        // Generate kode_kelas (contoh: X-IPA-A)
        $kodeKelas = "{$validated['tingkat']}-{$validated['jurusan']}-{$validated['nama_kelas']}";

        try {
            DB::beginTransaction();

            $kelas = Kelas::create([
                'tingkat' => $validated['tingkat'],
                'jurusan' => $validated['jurusan'],
                'nama_kelas' => $validated['nama_kelas'],
                'kode_kelas' => $kodeKelas,
                'guru_id' => $validated['wali_kelas'],
                'kapasitas' => $validated['kapasitas'],
                'tahun_ajaran' => now()->format('Y'), // Tahun ajaran sekarang
            ]);

            DB::commit();
            return redirect()->route('admin.kelas.index')
                ->with('success', 'Kelas berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan kelas: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $kelas = Kelas::with(['siswas', 'waliKelas'])
            ->withCount('siswas')
            ->findOrFail($id);
            
        return view('admin.kelas.show', compact('kelas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $waliKelas = User::where('role', 'guru')->get();
        $tingkat = ['X', 'XI', 'XII'];
        $jurusan = ['IPA', 'IPS', 'Bahasa', 'Agama', 'Umum'];
        
        return view('admin.kelas.edit', compact('kelas', 'waliKelas', 'tingkat', 'jurusan'));
        
        return view('admin.kelas.edit', compact('kelas', 'waliKelas', 'tingkat', 'jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        $validated = $request->validate([
            'tingkat' => 'required|string|max:10',
            'jurusan' => 'required|string|max:50',
            'nama_kelas' => 'required|string|max:1',
            'wali_kelas' => 'required|exists:users,id',
            'kapasitas' => 'required|integer|min:1|max:40',
        ]);

        // Generate kode_kelas (contoh: X-IPA-A)
        $kodeKelas = "{$validated['tingkat']}-{$validated['jurusan']}-{$validated['nama_kelas']}";

        try {
            DB::beginTransaction();

            $kelas->update([
                'tingkat' => $validated['tingkat'],
                'jurusan' => $validated['jurusan'],
                'nama_kelas' => $validated['nama_kelas'],
                'kode_kelas' => $kodeKelas,
                'guru_id' => $validated['wali_kelas'],
                'kapasitas' => $validated['kapasitas'],
            ]);

            DB::commit();
            return redirect()->route('admin.kelas.index')
                ->with('success', 'Data kelas berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui kelas: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        try {
            // Cek apakah kelas memiliki siswa
            if ($kelas->siswas()->count() > 0) {
                return back()->with('error', 'Tidak dapat menghapus kelas yang memiliki siswa');
            }

            $kelas->delete();
            return redirect()->route('admin.kelas.index')
                ->with('success', 'Kelas berhasil dihapus');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus kelas: ' . $e->getMessage());
        }
    }
}
