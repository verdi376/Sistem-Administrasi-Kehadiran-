<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengumpulanTugas extends Model
{
    protected $fillable = [
        'tugas_id',
        'user_id',
        'file_path',
        'file_name',
        'keterangan',
        'waktu_pengumpulan',
        'status',
        'nilai',
        'catatan_guru',
        'dikoreksi_pada'
    ];

    protected $casts = [
        'waktu_pengumpulan' => 'datetime',
        'dikoreksi_pada' => 'datetime',
        'nilai' => 'decimal:2'
    ];

    /**
     * Relasi ke model Tugas
     */
    public function tugas(): BelongsTo
    {
        return $this->belongsTo(Tugas::class);
    }

    /**
     * Relasi ke model User (siswa yang mengumpulkan)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cek apakah pengumpulan terlambat
     */
    public function isTerlambat(): bool
    {
        return $this->waktu_pengumpulan->gt($this->tugas->tanggal_selesai);
    }

    /**
     * Update status pengumpulan
     */
    public function updateStatus(): void
    {
        $this->status = $this->isTerlambat() ? 'terlambat' : 'terkirim';
        $this->save();
    }
}
