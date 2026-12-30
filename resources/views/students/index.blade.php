
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students | Student Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container">

        <div class="header">
            <div>
                <h2>Students</h2>
                <p>Manage all registered students here.</p>
            </div>

            <a href="{{ route('students.create') }}" class="add-btn">
                + Add Student
            </a>
        </div>

        <div class="table-card">

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)

                        <tr>
                            <td>
                                {{ $student->first_name }}
                                {{ $student->last_name }}
                            </td>

                            <td>{{ $student->email }}</td>

                            <td>{{ $student->phone }}</td>

                            <td>{{ $student->department }}</td>

                            <td>
                                <div class="action-links">

                                    <a href="{{ route('students.show', $student) }}">
                                        View
                                    </a>

                                    <a href="{{ route('students.edit', $student) }}">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('students.destroy', $student) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this student?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" style="text-align: center;">
                                No students found.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
