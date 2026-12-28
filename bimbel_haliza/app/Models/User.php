<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Daftar peran yang tersedia beserta labelnya.
     *
     * @var array<string, string>
     */
    public const ROLES = [
        'pemilik' => 'Pemilik',
        'guru' => 'Guru',
        'murid' => 'Murid',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'status_pembayaran',
        'bukti_pembayaran',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'bukti_pembayaran',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Apakah user adalah pemilik bimbel.
     */
    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    /**
     * Apakah user adalah guru.
     */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Apakah user adalah murid.
     */
    public function isMurid(): bool
    {
        return $this->role === 'murid';
    }

    /**
     * Guru dan pemilik boleh menambah, mengubah, dan menghapus jadwal.
     * Murid hanya boleh melihat.
     */
    public function canManageSchedules(): bool
    {
        return $this->isPemilik() || $this->isGuru();
    }

    /**
     * Profil murid (menyimpan jenjang) untuk user dengan peran murid.
     */
    public function murid(): HasOne
    {
        return $this->hasOne(Murid::class);
    }

    /**
     * Penilaian yang dibuat oleh guru ini.
     */
    public function nilaiDiberikan(): HasMany
    {
        return $this->hasMany(NilaiMurid::class, 'guru_id');
    }

    /**
     * Label peran yang mudah dibaca.
     */
    protected function roleLabel(): Attribute
    {
        return Attribute::get(
            fn () => self::ROLES[$this->role] ?? ucfirst((string) $this->role)
        );
    }
}
