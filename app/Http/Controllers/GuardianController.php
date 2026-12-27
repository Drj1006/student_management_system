<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Http\Request;

class GuardianController extends Controller
{
    public function store(Request $request, Student $student)
    {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'relation' => 'required',
            'phone' => 'required',
            'occupation' => 'nullable',
            'address' => 'nullable',
        ]);

        $student->guardians()->create($data); // student_id nije boshe

        return back();
    }

    public function destroy(Guardian $guardian)
    {
        $guardian->delete();
        return back();
    }
}