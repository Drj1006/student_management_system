<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
</head>
<body>
    <h1>Student Dashboard</h1>

    <h2>Profile</h2>
    @if ($student->photo_path)
        <img src="{{ asset('storage/' . $student->photo_path) }}" alt="Student photo" width="100">
    @endif
    <p>Student ID: {{ $student->student_code }}</p>
    <p>Name: {{ $student->first_name }} {{ $student->last_name }}</p>
    <p>Department: {{ $student->department }}</p>
    <p>Email: {{ $student->email }}</p>
    <p>Phone: {{ $student->phone }}</p>

    <h2>Registered Courses, Attendance and Result</h2>
    <table border="1" cellpadding="6">
        <tr>
            <th>Semester</th>
            <th>Course</th>
            <th>Credit</th>
            <th>Attendance</th>
            <th>Marks</th>
            <th>Grade</th>
            <th>Grade Point</th>
            <th>Result</th>
        </tr>
        @forelse ($enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->semester->semester_name }}</td>
                <td>{{ $enrollment->course->course_code }} - {{ $enrollment->course->course_name }}</td>
                <td>{{ $enrollment->course->credit }}</td>
                <td>
                    @if ($enrollment->total_count)
                        {{ round($enrollment->present_count / $enrollment->total_count * 100, 2) }}%
                        ({{ $enrollment->present_count }}/{{ $enrollment->total_count }})
                    @else
                        No class yet
                    @endif
                </td>
                <td>{{ $enrollment->result->marks ?? '-' }}</td>
                <td>{{ $enrollment->result->grade ?? '-' }}</td>
                <td>{{ $enrollment->result->grade_point ?? '-' }}</td>
                <td>{{ $enrollment->result->status ?? 'Not published' }}</td>
            </tr>
        @empty
            <tr><td colspan="8">No course registered yet.</td></tr>
        @endforelse
    </table>

    <h2>Fee Status</h2>
    <table border="1" cellpadding="6">
        <tr>
            <th>Semester</th>
            <th>Total</th>
            <th>Paid</th>
            <th>Due</th>
            <th>Status</th>
        </tr>
        @forelse ($fees as $fee)
            <tr>
                <td>{{ $fee->semester->semester_name }}</td>
                <td>{{ $fee->amount }}</td>
                <td>{{ $fee->paid_amount }}</td>
                <td>{{ $fee->due_amount }}</td>
                <td>{{ $fee->status }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No fee record yet.</td></tr>
        @endforelse
    </table>
</body>
</html>