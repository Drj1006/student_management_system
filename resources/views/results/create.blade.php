<h1>Marks Entry</h1>

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif
@foreach ($errors->all() as $error)
    <p style="color:red">{{ $error }}</p>
@endforeach

<form action="{{ route('results.create') }}" method="GET">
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

    <button type="submit">Show Students</button>
</form>

@if ($enrollments->isNotEmpty())
    <form action="{{ route('results.store') }}" method="POST">
        @csrf
        <input type="hidden" name="semester_id" value="{{ request('semester_id') }}">
        <input type="hidden" name="course_id" value="{{ request('course_id') }}">

        <table border="1" cellpadding="5">
            <tr><th>Student ID</th><th>Name</th><th>Marks</th><th>Grade</th><th>Grade Point</th><th>Status</th></tr>
            @foreach ($enrollments as $enrollment)
                <tr>
                    <td>{{ $enrollment->student->student_code }}</td>
                    <td>{{ $enrollment->student->first_name }} {{ $enrollment->student->last_name }}</td>
                    <td><input type="number" step="0.01" min="0" max="100" name="marks[{{ $enrollment->id }}]" value="{{ old('marks.' . $enrollment->id, $enrollment->result?->marks) }}"></td>
                    <td>{{ $enrollment->result?->grade }}</td>
                    <td>{{ $enrollment->result?->grade_point }}</td>
                    <td>{{ $enrollment->result?->status }}</td>
                </tr>
            @endforeach
        </table>

        <button type="submit">Save Result</button>
    </form>
@elseif (request('course_id'))
    <p>No students enrolled in this course.</p>
@endif