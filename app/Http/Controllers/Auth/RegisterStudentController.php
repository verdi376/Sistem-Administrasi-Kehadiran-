<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisterStudentController extends Controller
{
    /**
     * Tampilkan form registrasi siswa
     */
    public function create(): Response
    {
        return Inertia::render('Auth/RegisterStudent');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'nisn' => 'required|string|max:20|unique:users,nisn',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'hobi' => 'nullable|string|max:100',
            'asal_sekolah' => 'required|string|max:100',
            'pengalaman_organisasi' => 'nullable|string',
            'nama_ayah' => 'required|string|max:100',
            'pekerjaan_ayah' => 'required|string|max:50',
            'nama_ibu' => 'required|string|max:100',
            'pekerjaan_ibu' => 'required|string|max:50',
            'alamat_ortu' => 'required|string|max:255',
            'telepon_ortu' => 'required|string|max:20',
        ]);

        // Generate username dari NISN
        $username = 'siswa_' . $validated['nisn'];
        
        // Cek apakah username sudah ada, jika ya tambahkan angka acak
        $originalUsername = $username;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $originalUsername . $counter;
            $counter++;
        }

        // Buat user baru
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $username,
            'password' => Hash::make($validated['password']),
            'role' => 'siswa',
            'nisn' => $validated['nisn'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'agama' => $validated['agama'],
            'alamat' => $validated['alamat'],
            'telepon' => $validated['telepon'],
            'hobi' => $validated['hobi'] ?? null,
            'asal_sekolah' => $validated['asal_sekolah'],
            'pengalaman_organisasi' => $validated['pengalaman_organisasi'] ?? null,
            'nama_ayah' => $validated['nama_ayah'],
            'pekerjaan_ayah' => $validated['pekerjaan_ayah'],
            'nama_ibu' => $validated['nama_ibu'],
            'pekerjaan_ibu' => $validated['pekerjaan_ibu'],
            'alamat_ortu' => $validated['alamat_ortu'],
            'telepon_ortu' => $validated['telepon_ortu'],
            'status' => 'AKTIF',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang di sistem akademik.');
    }
}
