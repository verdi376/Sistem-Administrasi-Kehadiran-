<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nilai extends Model
{
    protected $table = 'nilais';
    
    protected $fillable = [
        'siswa_id',
        'mapel_id',
        'guru_id',
        'kelas_id',
        'tahun_ajaran',
        'semester',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'predikat',
        'deskripsi'
    ];
    
    protected $casts = [
        'nilai_tugas' => 'decimal:2',
        'nilai_uts' => 'decimal:2',
        'nilai_uas' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
        'tahun_ajaran' => 'integer'
    ];

    /**
     * Get the siswa that owns the nilai.
     */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    /**
     * Get the mapel that owns the nilai.
     */
    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }
    
    /**
     * Get the guru that owns the nilai.
     */
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
    
    /**
     * Get the kelas that owns the nilai.
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
