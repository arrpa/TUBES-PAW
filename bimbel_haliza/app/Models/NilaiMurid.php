<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiMurid extends Model
{
    protected $table = 'nilai_murid';

    /**
     * Kategori penilaian yang tersedia beserta labelnya.
     *
     * @var array<string, string>
     */
    public const KATEGORI = [
        'tugas' => 'Tugas',
        'quiz' => 'Quiz',
        'tryout' => 'Tryout',
        'ujian' => 'Ujian',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'murid_id',
        'guru_id',
        'mata_pelajaran',
        'kategori',
        'skor',
        'catatan',
        'tanggal_penilaian',
    ];

    /**
     * Murid yang dinilai.
     */
    public function murid(): BelongsTo
    {
        return $this->belongsTo(Murid::class);
    }

    /**
     * Guru yang terakhir mencatat penilaian ini.
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'skor' => 'decimal:2',
            'tanggal_penilaian' => 'date',
        ];
    }
}
