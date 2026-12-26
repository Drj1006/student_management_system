<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Details</title>
</head>
<body>
    <h2>Student Details</h2>
    <p>First name: {{ $student->first_name }}</p>
    <p>Last name: {{ $student->last_name }}</p>
    <p>Gender: {{ $student->gender }}</p>
    <p>Phone: {{ $student->phone }}</p>
    <p>Email: {{ $student->email }}</p>
    <p>Address: {{ $student->address }}</p>
    <p>Department: {{ $student->department }}</p>
    <p>Admission date: {{ $student->admission_date }}</p>
    <a href="{{ route('students.edit', $student) }}">Edit</a>
    <a href="{{ route('students.index') }}">Back</a>
</body>
</html>
