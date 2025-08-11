<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tugas extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'mapel_id',
        'guru_id',
        'kelas_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'file_path',
        'file_name',
        'status'
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    /**
     * Relasi ke model Mapel
     */
    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class);
    }

    /**
     * Relasi ke model User (guru)
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * Relasi ke model Kelas
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Relasi ke model PengumpulanTugas
     */
    public function pengumpulan(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class);
    }

    /**
     * Scope untuk tugas aktif (belum lewat deadline)
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'publish')
                    ->where('tanggal_selesai', '>=', now());
    }

    /**
     * Cek apakah tugas sudah dikumpulkan oleh siswa tertentu
     */
    public function sudahDikumpulkan($userId)
    {
        return $this->pengumpulan()->where('user_id', $userId)->exists();
    }
}
