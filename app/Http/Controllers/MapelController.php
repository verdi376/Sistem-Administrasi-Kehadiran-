<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
    {
        $mapels = Mapel::orderBy('jenis')->orderBy('nama_mapel')->get();
        return view('admin.mapel.index', compact('mapels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mapel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|unique:mapels,kode_mapel|max:10',
            'nama_mapel' => 'required|string|max:100',
            'jenis' => 'required|in:Umum,Kejuruan,Muatan Lokal',
            'deskripsi' => 'nullable|string',
        ]);

        Mapel::create($validated);

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mapel = Mapel::findOrFail($id);
        $gurus = \App\Models\User::where('role', 'guru')->get();
        $selectedGurus = $mapel->gurus->pluck('id')->toArray();
        
        return view('admin.mapel.edit', compact('mapel', 'gurus', 'selectedGurus'));
    }

    /**
     * Display the guru mapel page with list of teachers for each subject
     */
    public function guru()
    {
        // Ambil semua mapel dengan relasi gurus (bukan guru)
        $mapels = Mapel::with('gurus')->orderBy('nama_mapel')->get();
        
        // Hitung statistik
        $totalMapel = $mapels->count();
        $totalGuru = \App\Models\User::where('role', 'guru')->count();
        
        return view('admin.mapel.guru', compact('mapels', 'totalMapel', 'totalGuru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mapel = Mapel::findOrFail($id);
        
        $validated = $request->validate([
            'kode_mapel' => 'required|max:10|unique:mapels,kode_mapel,' . $mapel->id,
            'nama_mapel' => 'required|string|max:100',
            'jenis' => 'required|in:Umum,Kejuruan,Muatan Lokal',
            'deskripsi' => 'nullable|string',
            'guru_id' => 'nullable|array',
            'guru_id.*' => 'exists:users,id'
        ]);

        $mapel->update($validated);
        
        // Update guru pengampu
        if (isset($validated['guru_id'])) {
            $mapel->gurus()->sync($validated['guru_id']);
        } else {
            $mapel->gurus()->detach();
        }

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Data mata pelajaran berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    
    /**
     * Get teachers for a specific subject.
     */
    public function getGuru($id)
    {
        $mapel = Mapel::with('gurus')->findOrFail($id);
        $guruIds = $mapel->gurus->pluck('id')->toArray();
        
        return response()->json([
            'success' => true,
            'guru' => $guruIds
        ]);
    }
    
    /**
     * Update teachers for a specific subject.
     */
    public function updateGuru(Request $request, $id)
    {
        $request->validate([
            'guru_id' => 'nullable|array',
            'guru_id.*' => 'exists:users,id'  // Changed from gurus to users since we're relating to users table
        ]);
        
        $mapel = Mapel::findOrFail($id);
        
        // Use the many-to-many relationship method gurus() instead of guru()
        $mapel->gurus()->sync($request->guru_id ?? []);
        
        return redirect()->back()
            ->with('success', 'Data guru mapel berhasil diperbarui');
    }
}
