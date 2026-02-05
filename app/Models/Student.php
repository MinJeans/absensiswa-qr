<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'nis',
        'name',
        'class',
        'jurusan',
        'status',
        'photo_path',
        'qr_code_path',
        'qr_token',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
