<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Guru extends Model
{
    protected $table = 'gurus';
    
    protected $fillable = [
        'user_id',
        'nip',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_telepon',
        'email',
        'jabatan',
        'pendidikan_terakhir',
        'status_kepegawaian',
        'foto_profil'
    ];

    protected $dates = ['tanggal_lahir'];

    /**
     * Get the user that owns the guru profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the gender label.
     */
    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Get the employee status label.
     */
    public function getStatusKepegawaianLabelAttribute(): string
    {
        return $this->status_kepegawaian === 'PNS' ? 'PNS' : 'Honorer';
    }
}
