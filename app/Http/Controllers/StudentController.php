<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Semester;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'guardian.first_name' => 'required',
            'guardian.last_name' => 'required',
            'guardian.relation' => 'required',
            'guardian.phone' => 'required',
            'guardian.occupation' => 'nullable',
            'guardian.address' => 'nullable',
            'contact.name' => 'required',
            'contact.relation' => 'required',
            'contact.phone' => 'required',
            'contact.address' => 'nullable',
        ]);

        $student = Student::create($data);
        $student->student_code = 'STU-' . date('Y') . '-' . str_pad($student->id, 4, '0', STR_PAD_LEFT);
        if ($request->hasFile('photo')) {
            $student->photo_path = $request->file('photo')->store('students', 'public');
        }
        $student->save();

        // Check if this email already exists in users table
$request->validate([
    'email' => 'unique:users,email',
]);

// Generate a random temporary password
$tempPassword = Str::random(10);

// Create login account for the student
User::create([
    'name' => $student->first_name . ' ' . $student->last_name,
    'email' => $student->email,
    'password' => $tempPassword,
    'role' => 'student',
]);

        $student->guardians()->create($data['guardian']);
        $student->emergencyContacts()->create($data['contact']);
        $this->saveDocument($request, $student);

        return redirect()->route('students.show', $student)
    ->with('temp_password', $tempPassword);
    }

    public function show(Student $student)
    {
        $enrollments = $student->enrollments()
            ->with('semester', 'course')
            ->where('status', 'enrolled')
            ->get();

        return view('students.show', compact('student', 'enrollments'));
    }

    public function edit(Student $student)
    {
        $student->load('enrollments.semester', 'enrollments.course');
        $semesters = Semester::orderByDesc('start_date')->get();
        $courses = Course::orderBy('course_code')->get();
        return view('students.edit', compact('student', 'semesters', 'courses'));
    }

    public function update(Request $request, Student $student)
    {
        $g = 'nullable|required_with:guardian.first_name,guardian.last_name,guardian.relation,guardian.phone,guardian.occupation,guardian.address';
        $c = 'nullable|required_with:contact.name,contact.relation,contact.phone,contact.address';

        $data = $request->validate($this->rules($student->id) + [
            'guardian.first_name' => $g,
            'guardian.last_name' => $g,
            'guardian.relation' => $g,
            'guardian.phone' => $g,
            'guardian.occupation' => 'nullable',
            'guardian.address' => 'nullable',
            'contact.name' => $c,
            'contact.relation' => $c,
            'contact.phone' => $c,
            'contact.address' => 'nullable',
        ]);

        $student->fill($data);

        if ($request->hasFile('photo')) {
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }
            $student->photo_path = $request->file('photo')->store('students', 'public');
        }

        $student->save();

        if (!empty($data['guardian']['first_name'])) {
            $guardian = $student->guardians()->first();
            $guardian ? $guardian->update($data['guardian']) : $student->guardians()->create($data['guardian']);
        }

        if (!empty($data['contact']['name'])) {
            $contact = $student->emergencyContacts()->first();
            $contact ? $contact->update($data['contact']) : $student->emergencyContacts()->create($data['contact']);
        }

        $this->saveDocument($request, $student);

        return redirect()->route('students.show', $student);
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index');
    }

    private function rules($id = null)
    {
        return [
            'first_name' => 'required',
            'last_name' => 'required',
            'gender' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'address' => 'required',
            'department' => 'required',
            'admission_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'document_name' => 'nullable|required_with:document',
            'document' => 'nullable|required_with:document_name|file|mimes:pdf,jpg,jpeg,png|max:51200',
        ];
    }

    private function saveDocument(Request $request, Student $student)
    {
        if ($request->hasFile('document')) {
            $student->documents()->create([
                'document_name' => $request->document_name,
                'file_path' => $request->file('document')->store('documents'),
            ]);
        }
    }
}
