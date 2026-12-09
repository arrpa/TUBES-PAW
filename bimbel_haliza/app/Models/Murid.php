<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Murid extends Model
{
    /**
     * Nama tabel (bentuk tunggal, bukan "murids").
     *
     * @var string
     */
    protected $table = 'murid';

    /**
     * Daftar jenjang yang tersedia beserta labelnya.
     *
     * @var array<string, string>
     */
    public const JENJANG = [
        'paud' => 'Balita & PAUD',
        'sd' => 'Sekolah Dasar',
        'smp' => 'SMP',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'nama',
        'jenjang',
        'status_pembayaran',
    ];

    /**
     * Akun user pemilik profil murid ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Label jenjang yang mudah dibaca.
     */
    protected function jenjangLabel(): Attribute
    {
        return Attribute::get(
            fn () => self::JENJANG[$this->jenjang] ?? ucfirst((string) $this->jenjang)
        );
    }
}
