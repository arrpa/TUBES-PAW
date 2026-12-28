<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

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

    /**
     * Jadwal terdekat dari waktu sekarang, beserta label harinya.
     *
     * "Hari Ini" untuk kelas yang sedang berlangsung atau berikutnya hari ini,
     * "Besok" untuk kelas hari esok, dan nama hari untuk hari bimbel berikutnya.
     * Mengembalikan null bila tidak ada jadwal sama sekali.
     *
     * @return array{schedule: self, label: string}|null
     */
    public static function nearestHighlight(?Carbon $now = null): ?array
    {
        $now ??= now();

        $schedules = static::query()->orderBy('start_time')->get();

        if ($schedules->isEmpty()) {
            return null;
        }

        for ($offset = 0; $offset <= 7; $offset++) {
            $dayKey = self::dayKeyForIso($now->copy()->addDays($offset)->dayOfWeekIso);

            // Minggu dan hari tanpa jadwal dilewati.
            if ($dayKey === null) {
                continue;
            }

            $candidates = $schedules->filter(fn (self $schedule) => $schedule->day === $dayKey);

            // Hari ini: hanya kelas yang belum selesai yang dihitung.
            if ($offset === 0) {
                $nowTime = $now->format('H:i');
                $candidates = $candidates->filter(
                    fn (self $schedule) => $schedule->end_label > $nowTime
                );
            }

            if ($candidates->isEmpty()) {
                continue;
            }

            $schedule = $candidates->sortBy('start_time')->first();

            return [
                'schedule' => $schedule,
                'label' => match ($offset) {
                    0 => 'Hari Ini',
                    1 => 'Besok',
                    default => $schedule->day_label,
                },
            ];
        }

        return null;
    }

    /**
     * Ubah nomor hari ISO (1 = Senin ... 7 = Minggu) menjadi kunci hari jadwal.
     */
    private static function dayKeyForIso(int $isoDay): ?string
    {
        return [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
        ][$isoDay] ?? null;
    }
}
