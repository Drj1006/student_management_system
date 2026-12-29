<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    @php
        $guardian = $student->guardians->first();
        $contact = $student->emergencyContacts->first();
    @endphp

    <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <p>First name: <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}"></p>
        <p>Last name: <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}"></p>
        <p>Gender:
            <select name="gender">
                <option value="">Select</option>
                <option value="Male" @selected(old('gender', $student->gender) == 'Male')>Male</option>
                <option value="Female" @selected(old('gender', $student->gender) == 'Female')>Female</option>
                <option value="Other" @selected(old('gender', $student->gender) == 'Other')>Other</option>
            </select>
        </p>
        <p>Phone: <input type="text" name="phone" value="{{ old('phone', $student->phone) }}"></p>
        <p>Email: <input type="email" name="email" value="{{ old('email', $student->email) }}"></p>
        <p>Address: <input type="text" name="address" value="{{ old('address', $student->address) }}"></p>
        <p>Department: <input type="text" name="department" value="{{ old('department', $student->department) }}"></p>
        <p>Admission date: <input type="date" name="admission_date" value="{{ old('admission_date', $student->admission_date) }}"></p>

        <h3>Guardian</h3>
        <p>First name: <input type="text" name="guardian[first_name]" value="{{ old('guardian.first_name', $guardian?->first_name) }}"></p>
        <p>Last name: <input type="text" name="guardian[last_name]" value="{{ old('guardian.last_name', $guardian?->last_name) }}"></p>
        <p>Relation: <input type="text" name="guardian[relation]" value="{{ old('guardian.relation', $guardian?->relation) }}"></p>
        <p>Phone: <input type="text" name="guardian[phone]" value="{{ old('guardian.phone', $guardian?->phone) }}"></p>
        <p>Occupation: <input type="text" name="guardian[occupation]" value="{{ old('guardian.occupation', $guardian?->occupation) }}"></p>
        <p>Address: <input type="text" name="guardian[address]" value="{{ old('guardian.address', $guardian?->address) }}"></p>

        <h3>Emergency Contact</h3>
        <p>Name: <input type="text" name="contact[name]" value="{{ old('contact.name', $contact?->name) }}"></p>
        <p>Relation: <input type="text" name="contact[relation]" value="{{ old('contact.relation', $contact?->relation) }}"></p>
        <p>Phone: <input type="text" name="contact[phone]" value="{{ old('contact.phone', $contact?->phone) }}"></p>
        <p>Address: <input type="text" name="contact[address]" value="{{ old('contact.address', $contact?->address) }}"></p>

        <h3>Photo (max 2 MB)</h3>
        @if ($student->photo_path)
            <p><img src="{{ asset('storage/' . $student->photo_path) }}" width="100" alt="Current photo"></p>
        @endif
        <p>New photo: <input type="file" name="photo" accept="image/*"></p>

        <h3>New Document (optional, max 50 MB)</h3>
        <p>Document name: <input type="text" name="document_name" value="{{ old('document_name') }}"></p>
        <p>File: <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png"></p>

        <button type="submit">Update</button>
    </form>

    <h3>Uploaded Documents</h3>
    @forelse ($student->documents as $document)
        <form action="{{ route('documents.destroy', $document) }}" method="POST">
            @csrf
            @method('DELETE')
            {{ $document->document_name }} <button type="submit">Delete</button>
        </form>
    @empty
        <p>No document uploaded</p>
    @endforelse

        <h3>Enrollment (Add / Drop Course)</h3>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form action="{{ route('students.enrollments.store', $student) }}" method="POST">
        @csrf

        <select name="semester_id" required>
            <option value="">Select Semester</option>
            @foreach ($semesters as $semester)
                <option value="{{ $semester->id }}">{{ $semester->semester_name }}</option>
            @endforeach
        </select>

        <select name="course_id" required>
            <option value="">Select Course</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}">{{ $course->course_code }} - {{ $course->course_name }}</option>
            @endforeach
        </select>

        <button type="submit">Add Course</button>
    </form>

    <table border="1" cellpadding="5">
        <tr><th>Semester</th><th>Course</th><th>Status</th><th>Action</th></tr>
        @forelse ($student->enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->semester->semester_name }}</td>
                <td>{{ $enrollment->course->course_code }} - {{ $enrollment->course->course_name }}</td>
                <td>{{ $enrollment->status }}</td>
                <td>
                    @if ($enrollment->status === 'enrolled')
                        <form action="{{ route('enrollments.drop', $enrollment) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" onclick="return confirm('Drop this?')">Drop</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No course enrolled.</td></tr>
        @endforelse
    </table>

    <a href="{{ route('students.index') }}">Back</a>
</body>
</html>