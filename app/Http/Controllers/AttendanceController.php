<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Semester;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function create(Request $request)
    {
        $semesters = Semester::orderByDesc('start_date')->get();
        $courses = Course::orderBy('course_code')->get();
        $enrollments = collect();

        if ($request->filled(['semester_id', 'course_id', 'attendance_date'])) {
            $data = $this->validateClass($request);
            $enrollments = $this->classList($data);
        }

        return view('attendances.create', compact('semesters', 'courses', 'enrollments'));
    }

    public function store(Request $request)
    {
        $data = $this->validateClass($request);
        $request->validate([
            'status'   => 'required|array',
            'status.*' => 'in:present,absent',
        ]);

        foreach ($this->classList($data) as $enrollment) {
            if ($request->filled("status.{$enrollment->id}")) {
                Attendance::updateOrCreate(
                    ['enrollment_id' => $enrollment->id, 'attendance_date' => $data['attendance_date']],
                    ['status' => $request->input("status.{$enrollment->id}")]
                );
            }
        }

        return redirect()->route('attendances.create', $data)->with('success', 'Attendance saved.');
    }

    public function report(Request $request)
    {
        $semesters = Semester::orderByDesc('start_date')->get();
        $courses = Course::orderBy('course_code')->get();
        $enrollments = collect();

        if ($request->filled(['semester_id', 'course_id'])) {
            $enrollments = Enrollment::with('student')
                ->withCount([
                    'attendances as total_count',
                    'attendances as present_count' => fn($q) => $q->where('status', 'present'),
                ])
                ->where('semester_id', $request->semester_id)
                ->where('course_id', $request->course_id)
                ->where('status', 'enrolled')
                ->orderBy('student_id')
                ->get();
        }

        return view('attendances.report', compact('semesters', 'courses', 'enrollments'));
    }

    private function validateClass(Request $request)
    {
        return $request->validate([
            'semester_id'     => 'required|exists:semesters,id',
            'course_id'       => 'required|exists:courses,id',
            'attendance_date' => 'required|date|before_or_equal:today',
        ]);
    }

    private function classList(array $data)
    {
        return Enrollment::with([
            'student',
            'attendances' => fn($q) => $q->where('attendance_date', $data['attendance_date']),
        ])
            ->where('semester_id', $data['semester_id'])
            ->where('course_id', $data['course_id'])
            ->where('status', 'enrolled')
            ->orderBy('student_id')
            ->get();
    }
}
