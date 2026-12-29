<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = ['enrollment_id', 'marks', 'grade', 'grade_point', 'status'];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }
}