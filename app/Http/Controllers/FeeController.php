<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeeController extends Controller
{
    public function create(Request $request)
    {
        $students = Student::orderBy('student_code')->get();
        $semesters = Semester::orderByDesc('start_date')->get();

        $fee = null;
        if ($request->student_id && $request->semester_id) {
            $fee = Fee::where('student_id', $request->student_id)
                ->where('semester_id', $request->semester_id)
                ->first();
        }

        return view('fees.create', compact('students', 'semesters', 'fee'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id'   => 'required|exists:students,id',
            'semester_id'  => 'required|exists:semesters,id',
            'amount'       => 'required|numeric|decimal:0,2|min:1|max:99999999',
            'paid_amount'  => 'required|numeric|decimal:0,2|min:0|lte:amount',
            'payment_date' => [Rule::requiredIf($request->paid_amount > 0), 'nullable', 'date', 'before_or_equal:today'],
        ]);

        $data['due_amount'] = round($data['amount'] - $data['paid_amount'], 2);

        if ($data['due_amount'] == 0) {
            $data['status'] = 'Paid';
        } elseif ($data['paid_amount'] > 0) {
            $data['status'] = 'Partial';
        } else {
            $data['status'] = 'Unpaid';
            $data['payment_date'] = null;
        }

        Fee::updateOrCreate(
            ['student_id' => $data['student_id'], 'semester_id' => $data['semester_id']],
            $data
        );

        return redirect()
            ->route('fees.create', $request->only('student_id', 'semester_id'))
            ->with('success', 'Fee saved.');
    }
}