<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleToken extends Model
{
    protected $fillable = [
        'role',
        'token',
    ];
}
