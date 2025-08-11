<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Absensi extends Model
{
    protected $table = 'absensis';
    
    protected $fillable = [
        'guru_id',
        'mapel_id',
        'kelas_id',
        'pertemuan_ke',
        'materi',
        'tanggal',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    /**
     * Relasi ke model User (Guru)
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * Relasi ke model Mapel
     */
    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }
    
    /**
     * Relasi ke model Kelas
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
    
    /**
     * Relasi ke model AbsensiDetail (jika ada)
     */
    public function details(): HasMany
    {
        return $this->hasMany(AbsensiDetail::class, 'absensi_id');
    }
}
