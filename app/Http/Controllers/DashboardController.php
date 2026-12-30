<?php

namespace App\Http\Controllers;

use App\Models\Student;

class DashboardController extends Controller
{
    public function student(Student $student)
    {
        $enrollments = $student->enrollments()
            ->with('semester', 'course', 'result')
            ->withCount([
                'attendances as total_count',
                'attendances as present_count' => fn($q) => $q->where('status', 'present'),
            ])
            ->where('status', 'enrolled')
            ->get();

        $fees = $student->fees()->with('semester')->get();

        return view('dashboard.student', compact('student', 'enrollments', 'fees'));
    }
}