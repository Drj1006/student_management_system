
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Student Management System</title>
</head>
<body>

    <h1>Admin Portal</h1>
    <p>Welcome to the Student Management System.</p>

    <hr>

    <h2>Management Dashboard</h2>

    <ul>
        <li><a href="{{ route('students.index') }}">Student Management</a></li>
        <li><a href="{{ route('courses.index') }}">Course Management</a></li>
        <li><a href="{{ route('semesters.index') }}">Semester Management</a></li>
        <li><a href="{{ route('students.index') }}">Enrollment Management</a></li>
        <li><a href="{{ route('attendances.create') }}">Attendance Management</a></li>
        <li><a href="{{ route('results.create') }}">Result Management</a></li>
        <li><a href="{{ route('fees.create') }}">Fee Management</a></li>
    </ul>

    <hr>

    <p>Student Management System | Admin Portal</p>

</body>
</html>
