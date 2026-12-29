<h1>Attendance Report</h1>

<a href="{{ route('attendances.create') }}">Take Attendance</a>

<form action="{{ route('attendances.report') }}" method="GET">
    <select name="semester_id" required>
        <option value="">Select Semester</option>
        @foreach ($semesters as $semester)
            <option value="{{ $semester->id }}" @selected(request('semester_id') == $semester->id)>{{ $semester->semester_name }}</option>
        @endforeach
    </select>

    <select name="course_id" required>
        <option value="">Select Course</option>
        @foreach ($courses as $course)
            <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->course_code }} - {{ $course->course_name }}</option>
        @endforeach
    </select>

    <button type="submit">Show Report</button>
</form>

@if ($enrollments->isNotEmpty())
    <table border="1" cellpadding="5">
        <tr><th>Student ID</th><th>Name</th><th>Total Classes</th><th>Present</th><th>Absent</th><th>Percentage</th></tr>
        @foreach ($enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->student->student_code }}</td>
                <td>{{ $enrollment->student->first_name }} {{ $enrollment->student->last_name }}</td>
                <td>{{ $enrollment->total_count }}</td>
                <td>{{ $enrollment->present_count }}</td>
                <td>{{ $enrollment->total_count - $enrollment->present_count }}</td>
                <td>{{ $enrollment->total_count ? round($enrollment->present_count / $enrollment->total_count * 100, 1) . '%' : 'N/A' }}</td>
            </tr>
        @endforeach
    </table>
@elseif (request('course_id'))
    <p>No students enrolled in this course.</p>
@endif