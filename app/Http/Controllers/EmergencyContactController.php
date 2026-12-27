<?php

namespace App\Http\Controllers;

use App\Models\EmergencyContact;
use App\Models\Student;
use Illuminate\Http\Request;

class EmergencyContactController extends Controller
{
    public function store(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required',
            'relation' => 'required',
            'phone' => 'required',
            'address' => 'nullable',
        ]);

        $student->emergencyContacts()->create($data);

        return back();
    }

    public function destroy(EmergencyContact $emergencyContact)
    {
        $emergencyContact->delete();
        return back();
    }
}