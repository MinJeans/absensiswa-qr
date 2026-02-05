<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'student_id',
        'scanned_at',
        'clock_out',
        'status',
        'attachment_path',
        'notes',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
        'clock_out' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
