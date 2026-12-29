<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{

    public function store(Request $request, Student $student)
    {
        $data = $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'course_id'   => 'required|exists:courses,id',
        ]);

        $enrollment = $student->enrollments()->firstOrNew($data);

        if ($enrollment->exists && $enrollment->status === 'enrolled') {
            return back()->withErrors(['course_id' => 'Ei course age thekei neya ache.']);
        }

        $enrollment->enrollment_date = now();
        $enrollment->status = 'enrolled';
        $enrollment->save();

        return back()->with('success', 'Course added.');
    }

    public function drop(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'dropped']);

        return back()->with('success', 'Course dropped.');
    }
}