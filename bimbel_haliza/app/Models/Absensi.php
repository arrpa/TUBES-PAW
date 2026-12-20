<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    public const STATUS = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'];

    protected $table = 'absensi';
    protected $fillable = ['murid_id', 'guru_id', 'tanggal', 'status'];
    protected $casts = ['tanggal' => 'date'];

}
