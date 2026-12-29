<h1>Take Attendance</h1>

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif
@foreach ($errors->all() as $error)
    <p style="color:red">{{ $error }}</p>
@endforeach

<form action="{{ route('attendances.create') }}" method="GET">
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

    <input type="date" name="attendance_date" value="{{ request('attendance_date', now()->format('Y-m-d')) }}" required>

    <button type="submit">Show Students</button>
</form>

@if ($enrollments->isNotEmpty())
    <form action="{{ route('attendances.store') }}" method="POST">
        @csrf
        <input type="hidden" name="semester_id" value="{{ request('semester_id') }}">
        <input type="hidden" name="course_id" value="{{ request('course_id') }}">
        <input type="hidden" name="attendance_date" value="{{ request('attendance_date') }}">

        <table border="1" cellpadding="5">
            <tr><th>Student ID</th><th>Name</th><th>Attendance</th></tr>
            @foreach ($enrollments as $enrollment)
                @php $status = $enrollment->attendances->first()?->status ?? 'present'; @endphp
                <tr>
                    <td>{{ $enrollment->student->student_code }}</td>
                    <td>{{ $enrollment->student->first_name }} {{ $enrollment->student->last_name }}</td>
                    <td>
                        <label><input type="radio" name="status[{{ $enrollment->id }}]" value="present" @checked($status === 'present')> Present</label>
                        <label><input type="radio" name="status[{{ $enrollment->id }}]" value="absent" @checked($status === 'absent')> Absent</label>
                    </td>
                </tr>
            @endforeach
        </table>

        <button type="submit">Save Attendance</button>
    </form>
@elseif (request('course_id'))
    <p>No students enrolled in this course.</p>
@endif