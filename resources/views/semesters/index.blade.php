<h1>Semesters</h1>

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif
@if (session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<a href="{{ route('semesters.create') }}">Add Semester</a>

<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Action</th>
    </tr>
    @forelse ($semesters as $semester)
        <tr>
            <td>{{ $semester->semester_name }}</td>
            <td>{{ $semester->start_date->format('d-m-Y') }}</td>
            <td>{{ $semester->end_date->format('d-m-Y') }}</td>
            <td>
                <a href="{{ route('semesters.edit', $semester) }}">Edit</a>

                <form action="{{ route('semesters.destroy', $semester) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this semester?')">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">No semester found.</td></tr>
    @endforelse
</table>