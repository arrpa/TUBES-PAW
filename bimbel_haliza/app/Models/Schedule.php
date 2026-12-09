<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    /**
     * Daftar hari belajar bimbel.
     *
     * @var array<string, string>
     */
    public const DAYS = [
        'senin' => 'Senin',
        'selasa' => 'Selasa',
        'rabu' => 'Rabu',
        'kamis' => 'Kamis',
        'jumat' => 'Jumat',
        'sabtu' => 'Sabtu',
    ];

    /**
     * Daftar jenjang yang tersedia.
     *
     * @var array<string, string>
     */
    public const LEVELS = [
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
        'subject',
        'level',
        'day',
        'start_time',
        'end_time',
        'teacher',
        'room',
        'note',
    ];

    /**
     * Label hari dalam bahasa Indonesia.
     */
    protected function dayLabel(): Attribute
    {
        return Attribute::get(
            fn () => self::DAYS[$this->day] ?? ucfirst((string) $this->day)
        );
    }

    /**
     * Label jenjang yang mudah dibaca.
     */
    protected function levelLabel(): Attribute
    {
        return Attribute::get(
            fn () => self::LEVELS[$this->level] ?? ucfirst((string) $this->level)
        );
    }

    /**
     * Jam mulai dalam format HH:MM.
     */
    protected function startLabel(): Attribute
    {
        return Attribute::get(fn () => substr((string) $this->start_time, 0, 5));
    }

    /**
     * Jam selesai dalam format HH:MM.
     */
    protected function endLabel(): Attribute
    {
        return Attribute::get(fn () => substr((string) $this->end_time, 0, 5));
    }
}
