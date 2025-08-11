<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'agama' => ['nullable', 'string', 'max:20'],
            'hobi' => ['nullable', 'string', 'max:100'],
            'pengalaman_organisasi' => ['nullable', 'string'],
            'foto_profil' => [
                'nullable',
                File::image()
                    ->max(2048) // 2MB
                    ->dimensions(
                        Rule::dimensions()
                            ->ratio(1) // Memastikan rasio 1:1
                            ->maxWidth(2000)
                            ->maxHeight(2000)
                            ->minWidth(100)
                            ->minHeight(100)
                            ->ratio(1) // 1:1 aspect ratio
                    ),
            ],
        ];

        // Tambahkan validasi khusus berdasarkan role
        $user = $this->user();
        
        if ($user->hasRole('siswa')) {
            $rules = array_merge($rules, [
                'nisn' => ['nullable', 'string', 'max:20'],
                'asal_sekolah' => ['nullable', 'string', 'max:255'],
                'hobi' => ['nullable', 'string', 'max:255'],
                'pengalaman_organisasi' => ['nullable', 'string'],
                'nama_ayah' => ['nullable', 'string', 'max:255'],
                'pekerjaan_ayah' => ['nullable', 'string', 'max:255'],
                'nama_ibu' => ['nullable', 'string', 'max:255'],
                'pekerjaan_ibu' => ['nullable', 'string', 'max:255'],
                'alamat_ortu' => ['nullable', 'string', 'max:255'],
                'telepon_ortu' => ['nullable', 'string', 'max:20'],
            ]);
        } elseif ($user->hasRole('guru')) {
            $rules = array_merge($rules, [
                'nip' => ['nullable', 'string', 'max:20'],
                'mapel_id' => ['nullable', 'exists:mapels,id'],
                'pendidikan_terakhir' => ['nullable', 'string', 'max:100'],
                'tahun_masuk' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            ]);
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'foto_profil.image' => 'File harus berupa gambar',
            'foto_profil.max' => 'Ukuran file tidak boleh lebih dari 2MB',
            'foto_profil.dimensions' => 'Rasio gambar harus 1:1 (persegi) dengan ukuran minimal 100x100 piksel',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan',
        ];
    }
}
