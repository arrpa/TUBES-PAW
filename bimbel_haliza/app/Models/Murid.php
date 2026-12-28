<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Murid extends Model
{
    public const BATAS_PRESTASI = 85;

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
     * Riwayat penilaian murid.
     */
    public function nilai(): HasMany
    {
        return $this->hasMany(NilaiMurid::class);
    }

    /**
     * Rata-rata seluruh skor, atau null jika belum ada penilaian.
     */
    protected function rataRataNilai(): Attribute
    {
        return Attribute::get(fn () => $this->nilai->isEmpty()
            ? null
            : (float) $this->nilai->avg('skor'));
    }

    /**
     * Skor tertinggi, atau null jika belum ada penilaian.
     */
    protected function nilaiTertinggi(): Attribute
    {
        return Attribute::get(fn () => $this->nilai->isEmpty()
            ? null
            : (float) $this->nilai->max('skor'));
    }

    /**
     * Predikat berdasarkan rata-rata nilai.
     */
    protected function predikat(): Attribute
    {
        return Attribute::get(function () {
            $average = $this->rata_rata_nilai;

            if ($average === null) {
                return null;
            }

            return match (true) {
                $average >= 85 => 'A',
                $average >= 70 => 'B',
                $average >= 55 => 'C',
                default => 'D',
            };
        });
    }

    /**
     * Ringkasan performa berdasarkan rata-rata nilai.
     */
    protected function statusPerforma(): Attribute
    {
        return Attribute::get(function () {
            $average = $this->rata_rata_nilai;

            return match (true) {
                $average === null => 'Belum Dinilai',
                $average >= self::BATAS_PRESTASI => 'Berprestasi',
                $average >= 70 => 'Aman',
                default => 'Perlu Perhatian',
            };
        });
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
