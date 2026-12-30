<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'phone',
        'email',
        'address',
        'department',
        'admission_date',
    ];

    public function guardians()
    {
        return $this->hasMany(Guardian::class);
    }

    public function emergencyContacts()
    {
        return $this->hasMany(EmergencyContact::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }
}
