<h1>Courses</h1>

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif
@if (session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<a href="{{ route('courses.create') }}">Add Course</a>

<table border="1" cellpadding="5">
    <tr>
        <th>Code</th>
        <th>Name</th>
        <th>Department</th>
        <th>Credit</th>
        <th>Action</th>
    </tr>
    @forelse ($courses as $course)
        <tr>
            <td>{{ $course->course_code }}</td>
            <td>{{ $course->course_name }}</td>
            <td>{{ $course->department }}</td>
            <td>{{ $course->credit }}</td>
            <td>
                <a href="{{ route('courses.edit', $course) }}">Edit</a>

                <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this course?')">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No course found.</td></tr>
    @endforelse
</table>