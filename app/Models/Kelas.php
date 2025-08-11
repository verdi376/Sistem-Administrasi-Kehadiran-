<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kelas extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'jurusan',
        'kode_kelas',
        'guru_id',
        'kapasitas',
        'keterangan',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'kapasitas' => 'integer',
    ];

    /**
     * Get the wali kelas (guru) for the kelas.
     */
    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * Get the siswas for the kelas.
     */
    public function siswas(): HasMany
    {
        return $this->hasMany(User::class, 'kelas_id')->where('role', 'siswa');
    }

    /**
     * Get the jadwal for the kelas.
     */
    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    /**
     * Get the jumlah siswa in the kelas.
     */
    public function getJumlahSiswaAttribute(): int
    {
        return $this->siswas()->count();
    }

    /**
     * Get the nama lengkap kelas.
     */
    public function getNamaLengkapAttribute(): string
    {
        return "{$this->tingkat} {$this->jurusan} {$this->nama_kelas}";
    }

    /**
     * Get the jadwals for the kelas.
     */
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    /**
     * The mapels that belong to the kelas.
     */
    public function mapels(): BelongsToMany
    {
        return $this->belongsToMany(Mapel::class, 'jadwals', 'kelas_id', 'mapel_id')
            ->withPivot('guru_id', 'hari', 'jam_mulai', 'jam_selesai')
            ->withTimestamps();
    }
}
