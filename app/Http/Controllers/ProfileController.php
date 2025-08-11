<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Intervention\Image\Facades\Image;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil user (semua role)
     */
    public function show(Request $request)
    {
        $user = Auth::user();
        
        // Load relasi yang diperlukan berdasarkan role
        $relations = [];
        
        // Untuk semua user
        if (method_exists($user, 'kelas')) {
            $relations[] = 'kelas';
        }
        
        if (method_exists($user, 'mapel')) {
            $relations[] = 'mapel';
        }
        
        // Load relasi jika ada
        if (!empty($relations)) {
            $user->load($relations);
        }
        
        // Format tanggal lahir untuk form
        if ($user->tanggal_lahir) {
            $user->tanggal_lahir_formatted = $user->tanggal_lahir->format('Y-m-d');
        }
        
        return view('profile.show', compact('user'));
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        
        // Format tanggal lahir untuk form
        if ($user->tanggal_lahir) {
            $user->tanggal_lahir_formatted = $user->tanggal_lahir->format('Y-m-d');
        }
        
        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        
        // Validasi file
        $request->validate([
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        // Handle hapus foto profil
        if ($request->has('hapus_foto') && $request->hapus_foto == '1') {
            if ($user->foto_profil) {
                Storage::delete('public/' . $user->foto_profil);
                $user->foto_profil = null;
                $user->save();
                return Redirect::route('profile.show')
                    ->with('success', 'Foto profil berhasil dihapus.');
            }
        }
        
        // Handle upload foto profil baru
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada
            if ($user->foto_profil) {
                Storage::delete('public/' . $user->foto_profil);
            }
            
            // Proses upload dan resize foto
            $file = $request->file('foto_profil');
            $filename = 'profile-' . time() . '.' . $file->getClientOriginalExtension();
            
            // Simpan file di storage/app/public/profile
            $path = $file->storeAs('profile', $filename, 'public');
            
            // Resize gambar menggunakan Intervention Image
            $img = Image::make($file);
            $img->fit(400, 400, function ($constraint) {
                $constraint->upsize();
            });
            $img->save(storage_path('app/public/' . $path));
            
            $user->foto_profil = $path;
            $user->save();
            
            return Redirect::route('profile.show')
                ->with('success', 'Foto profil berhasil diperbarui.');
        }
        
        // Konversi jenis_kelamin dari 'L'/'P' ke 'Laki-laki'/'Perempuan' jika perlu
        if (isset($data['jenis_kelamin'])) {
            $data['jenis_kelamin'] = $data['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan';
        }
        
        // Hapus field yang tidak perlu diisi jika kosong
        $fieldsToCheck = ['password', 'password_confirmation'];
        foreach ($fieldsToCheck as $field) {
            if (isset($data[$field]) && empty($data[$field])) {
                unset($data[$field]);
            }
        }
        
        // Update data user
        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('profile.show')
            ->with('success', 'Profil berhasil diperbarui!');
    }
    
    /**
     * Hapus foto profil
     */
    public function deletePhoto(Request $request)
    {
        $user = $request->user();
        
        if ($user->foto_profil) {
            try {
                // Hapus file dari storage
                Storage::delete('public/' . $user->foto_profil);
                
                // Update kolom foto_profil di database
                $user->foto_profil = null;
                $user->save();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Foto profil berhasil dihapus',
                    'default_photo' => $user->foto_profil_url
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus foto profil: ' . $e->getMessage()
                ], 500);
            }
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Tidak ada foto profil yang bisa dihapus'
        ], 404);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        
        // Hapus foto profil jika ada
        if ($user->foto_profil) {
            Storage::delete('public/' . $user->foto_profil);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Akun berhasil dihapus');
    }
}
