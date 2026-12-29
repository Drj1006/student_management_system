<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'enrollment_id',
        'attendance_date',
        'status',
    ];

    protected $casts = ['attendance_date' => 'date'];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }
}