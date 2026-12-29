<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Details</title>
</head>
<body>
    <h2>Student Details</h2>

    @if ($student->photo_path)
        <img src="{{ asset('storage/' . $student->photo_path) }}" width="150" alt="Student photo">
    @else
        <p>No photo</p>
    @endif

    <p>Student ID: {{ $student->student_code }}</p>
    <p>First name: {{ $student->first_name }}</p>
    <p>Last name: {{ $student->last_name }}</p>
    <p>Gender: {{ $student->gender }}</p>
    <p>Phone: {{ $student->phone }}</p>
    <p>Email: {{ $student->email }}</p>
    <p>Address: {{ $student->address }}</p>
    <p>Department: {{ $student->department }}</p>
    <p>Admission date: {{ $student->admission_date }}</p>

    <h3>Guardians</h3>
    @forelse ($student->guardians as $guardian)
        <p>{{ $guardian->first_name }} {{ $guardian->last_name }} ({{ $guardian->relation }}), {{ $guardian->phone }}, {{ $guardian->occupation }}, {{ $guardian->address }}</p>
    @empty
        <p>No guardian added</p>
    @endforelse

    <h3>Emergency Contacts</h3>
    @forelse ($student->emergencyContacts as $contact)
        <p>{{ $contact->name }} ({{ $contact->relation }}), {{ $contact->phone }}, {{ $contact->address }}</p>
    @empty
        <p>No emergency contact added</p>
    @endforelse

    <h3>Documents</h3>
    @forelse ($student->documents as $document)
        <p>{{ $document->document_name }} <a href="{{ route('documents.download', $document) }}">Download</a></p>
    @empty
        <p>No document uploaded</p>
    @endforelse

    <a href="{{ route('students.edit', $student) }}">Edit</a>
    <a href="{{ route('students.index') }}">Back</a>

    <h3>Registered Courses</h3>

<table border="1" cellpadding="5">
    <tr>
        <th>Semester</th>
        <th>Course Code</th>
        <th>Course Name</th>
        <th>Credit</th>
    </tr>
    @forelse ($enrollments as $enrollment)
        <tr>
            <td>{{ $enrollment->semester->semester_name }}</td>
            <td>{{ $enrollment->course->course_code }}</td>
            <td>{{ $enrollment->course->course_name }}</td>
            <td>{{ $enrollment->course->credit }}</td>
        </tr>
    @empty
        <tr><td colspan="4">No course registered.</td></tr>
    @endforelse
</table>
</body>
</html>