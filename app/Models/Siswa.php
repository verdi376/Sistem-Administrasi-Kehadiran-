<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Kelas;

class Siswa extends Model
{
    protected $table = 'siswas';
    
    protected $fillable = [
        'nama',
        'nis',
        'kelas_id',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'email',
        'no_telepon',
        'user_id'
    ];

    protected $dates = [
        'tanggal_lahir',
        'created_at',
        'updated_at'
    ];

    /**
     * Get the user that owns the siswa.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the kelas that owns the siswa.
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Get the absensi for the siswa.
     */
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    /**
     * Get the nilai for the siswa.
     */
    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }
}

