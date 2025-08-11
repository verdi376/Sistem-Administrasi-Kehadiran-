<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin, guru, siswa
        'nisn',
        'nuptk',
        'kelas_id',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'telepon',
        'hobi',
        'foto_profil',
        'pengalaman_organisasi',
        'asal_sekolah',
        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'alamat_ortu',
        'telepon_ortu',
        'status',
        'tahun_masuk'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'tanggal_lahir' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'two_factor_confirmed_at' => 'datetime',
    ];
    
    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['foto_profil_url'];
    
    /**
     * Get the URL to the user's profile photo.
     *
     * @return string
     */
    public function getFotoProfilUrlAttribute()
    {
        if ($this->foto_profil) {
            if (strpos($this->foto_profil, 'http') === 0) {
                return $this->foto_profil;
            }
            
            if (Storage::exists('public/' . $this->foto_profil)) {
                return asset('storage/' . $this->foto_profil);
            }
        }
        
        // Default avatar berdasarkan jenis kelamin
        $defaultAvatar = $this->jenis_kelamin === 'P' || $this->jenis_kelamin === 'Perempuan' 
            ? 'assets/img/avatar/avatar-2.png' 
            : 'assets/img/avatar/avatar-1.png';
            
        return asset($defaultAvatar);
    }

    /**
     * Get the role of the user.
     */
    public function getRoleAttribute($value)
    {
        return strtolower($value);
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole($role)
    {
        return $this->role === strtolower($role);
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole($roles)
    {
        if (is_array($roles)) {
            return in_array($this->role, array_map('strtolower', $roles));
        }
        
        return $this->role === strtolower($roles);
    }

    /**
     * Relasi ke model Absensi
     */
    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    /**
     * Get the nilai for the user.
     */
    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }
    
    /**
     * Relasi ke model Kelas (untuk siswa)
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Get the guru record associated with the user.
     */
    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class, 'user_id', 'id');
    }
    
    /**
     * Get the mapels that the guru teaches.
     */
    public function mapels(): BelongsToMany
    {
        return $this->belongsToMany(Mapel::class, 'guru_mapel', 'guru_id', 'mapel_id');
    }
    
    /**
     * Get the jadwals for the guru.
     */
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'guru_id');
    }
    
    /**
     * Relasi ke model Mapel (untuk guru)
     */
    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }
    
    /**
     * Relasi ke model PengumpulanTugas (untuk siswa)
     */
    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(\App\Models\PengumpulanTugas::class, 'user_id');
    }
}
