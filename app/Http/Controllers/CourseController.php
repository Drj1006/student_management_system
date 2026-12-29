<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::orderBy('course_code')->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        Course::create($this->validateCourse($request));
        return redirect()->route('courses.index')->with('success', 'Course added.');
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $course->update($this->validateCourse($request, $course));
        return redirect()->route('courses.index')->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        if (Enrollment::where('course_id', $course->id)->exists()) {
            return back()->with('error', 'This course has enrollments and cannot be deleted.');
        }

        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted.');
    }

    private function validateCourse(Request $request, ?Course $course = null)
    {
        return $request->validate([
            'course_code' => ['required', 'max:20', Rule::unique('courses')->ignore($course)],
            'course_name' => 'required|max:255',
            'department'  => 'required|max:100',
            'credit'      => 'required|numeric|min:0.5|max:6',
        ]);
    }
}