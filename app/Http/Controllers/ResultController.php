<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Result;
use App\Models\Semester;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function create(Request $request)
    {
        $semesters = Semester::orderByDesc('start_date')->get();
        $courses = Course::orderBy('course_code')->get();
        $enrollments = collect();

        if ($request->filled(['semester_id', 'course_id'])) {
            $enrollments = $this->classList($request);
        }

        return view('results.create', compact('semesters', 'courses', 'enrollments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'course_id'   => 'required|exists:courses,id',
            'marks'       => 'required|array',
            'marks.*'     => 'nullable|numeric|min:0|max:100',
        ]);

        foreach ($this->classList($request) as $enrollment) {
            $marks = $request->input("marks.{$enrollment->id}");

            if ($marks === null) {
                continue;
            }

            [$grade, $point] = $this->grade($marks);

            Result::updateOrCreate(
                ['enrollment_id' => $enrollment->id],
                [
                    'marks'       => $marks,
                    'grade'       => $grade,
                    'grade_point' => $point,
                    'status'      => $point > 0 ? 'Pass' : 'Fail',
                ]
            );
        }

        return redirect()
            ->route('results.create', $request->only('semester_id', 'course_id'))
            ->with('success', 'Result saved.');
    }

    private function classList(Request $request)
    {
        return Enrollment::with('student', 'result')
            ->where('semester_id', $request->semester_id)
            ->where('course_id', $request->course_id)
            ->where('status', 'enrolled')
            ->orderBy('student_id')
            ->get();
    }

    private function grade($marks)
    {
        return match (true) {
            $marks >= 80 => ['A+', 4.00],
            $marks >= 75 => ['A', 3.75],
            $marks >= 70 => ['A-', 3.50],
            $marks >= 65 => ['B+', 3.25],
            $marks >= 60 => ['B', 3.00],
            $marks >= 55 => ['B-', 2.75],
            $marks >= 50 => ['C+', 2.50],
            $marks >= 45 => ['C', 2.25],
            $marks >= 40 => ['D', 2.00],
            default      => ['F', 0.00],
        };
    }
}