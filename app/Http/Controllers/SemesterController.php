<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SemesterController extends Controller
{
    public function index()
    {
        $semesters = Semester::orderByDesc('start_date')->get();
        return view('semesters.index', compact('semesters'));
    }

    public function create()
    {
        return view('semesters.create');
    }

    public function store(Request $request)
    {
        Semester::create($this->validateSemester($request));
        return redirect()->route('semesters.index')->with('success', 'Semester added.');
    }

    public function edit(Semester $semester)
    {
        return view('semesters.edit', compact('semester'));
    }

    public function update(Request $request, Semester $semester)
    {
        $semester->update($this->validateSemester($request, $semester));
        return redirect()->route('semesters.index')->with('success', 'Semester updated.');
    }

    public function destroy(Semester $semester)
    {
        if (Enrollment::where('semester_id', $semester->id)->exists()) {
            return back()->with('error', 'This semester has enrollments and cannot be deleted.');
        }

        if ($semester->fees()->exists()) {
            return back()->with('error', 'This semester has fee records and cannot be deleted.');
        }

        $semester->delete();
        return redirect()->route('semesters.index')->with('success', 'Semester deleted.');
    }

    private function validateSemester(Request $request, ?Semester $semester = null)
    {
        return $request->validate([
            'semester_name' => ['required', 'max:50', Rule::unique('semesters')->ignore($semester)],
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after:start_date',
        ]);
    }
}
