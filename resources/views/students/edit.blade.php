
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Student</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="edit-student-page">

<div class="edit-student-container">

    <div class="edit-header">
        <h2>Edit Student</h2>
        <p>Update student information and manage course enrollment.</p>
    </div>

    @php
        $guardian = $student->guardians->first();
        $contact = $student->emergencyContacts->first();
    @endphp

    <!-- Edit Student Form -->
    <div class="edit-card">

        @if ($errors->any())
            <div class="edit-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('students.update', $student) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- Student Information -->
            <div class="edit-section">
                <h3>Student Information</h3>

                <div class="edit-grid">

                    <div class="edit-group">
                        <label>First Name</label>
                        <input type="text" name="first_name"
                            value="{{ old('first_name', $student->first_name) }}">
                    </div>

                    <div class="edit-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name"
                            value="{{ old('last_name', $student->last_name) }}">
                    </div>

                    <div class="edit-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="">Select Gender</option>
                            <option value="Male" @selected(old('gender', $student->gender) == 'Male')>Male</option>
                            <option value="Female" @selected(old('gender', $student->gender) == 'Female')>Female</option>
                            <option value="Other" @selected(old('gender', $student->gender) == 'Other')>Other</option>
                        </select>
                    </div>

                    <div class="edit-group">
                        <label>Phone</label>
                        <input type="text" name="phone"
                            value="{{ old('phone', $student->phone) }}">
                    </div>

                    <div class="edit-group">
                        <label>Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $student->email) }}">
                    </div>

                    <div class="edit-group">
                        <label>Department</label>
                        <input type="text" name="department"
                            value="{{ old('department', $student->department) }}">
                    </div>

                    <div class="edit-group">
                        <label>Address</label>
                        <input type="text" name="address"
                            value="{{ old('address', $student->address) }}">
                    </div>

                    <div class="edit-group">
                        <label>Admission Date</label>
                        <input type="date" name="admission_date"
                            value="{{ old('admission_date', $student->admission_date ? \Illuminate\Support\Carbon::parse($student->admission_date)->format('Y-m-d') : '') }}">
                    </div>

                </div>
            </div>

            <!-- Guardian -->
            <div class="edit-section">
                <h3>Guardian Information</h3>

                <div class="edit-grid">

                    <div class="edit-group">
                        <label>First Name</label>
                        <input type="text" name="guardian[first_name]"
                            value="{{ old('guardian.first_name', $guardian?->first_name) }}">
                    </div>

                    <div class="edit-group">
                        <label>Last Name</label>
                        <input type="text" name="guardian[last_name]"
                            value="{{ old('guardian.last_name', $guardian?->last_name) }}">
                    </div>

                    <div class="edit-group">
                        <label>Relation</label>
                        <input type="text" name="guardian[relation]"
                            value="{{ old('guardian.relation', $guardian?->relation) }}">
                    </div>

                    <div class="edit-group">
                        <label>Phone</label>
                        <input type="text" name="guardian[phone]"
                            value="{{ old('guardian.phone', $guardian?->phone) }}">
                    </div>

                    <div class="edit-group">
                        <label>Occupation</label>
                        <input type="text" name="guardian[occupation]"
                            value="{{ old('guardian.occupation', $guardian?->occupation) }}">
                    </div>

                    <div class="edit-group">
                        <label>Address</label>
                        <input type="text" name="guardian[address]"
                            value="{{ old('guardian.address', $guardian?->address) }}">
                    </div>

                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="edit-section">
                <h3>Emergency Contact</h3>

                <div class="edit-grid">

                    <div class="edit-group">
                        <label>Name</label>
                        <input type="text" name="contact[name]"
                            value="{{ old('contact.name', $contact?->name) }}">
                    </div>

                    <div class="edit-group">
                        <label>Relation</label>
                        <input type="text" name="contact[relation]"
                            value="{{ old('contact.relation', $contact?->relation) }}">
                    </div>

                    <div class="edit-group">
                        <label>Phone</label>
                        <input type="text" name="contact[phone]"
                            value="{{ old('contact.phone', $contact?->phone) }}">
                    </div>

                    <div class="edit-group">
                        <label>Address</label>
                        <input type="text" name="contact[address]"
                            value="{{ old('contact.address', $contact?->address) }}">
                    </div>

                </div>
            </div>

            <!-- Photo -->
            <div class="edit-section">
                <h3>Student Photo</h3>

                <div class="edit-upload">

                    @if ($student->photo_path)
                        <p>Current Photo</p>

                        <img
                            src="{{ asset('storage/' . $student->photo_path) }}"
                            class="current-photo"
                            alt="Current student photo"
                        >
                    @endif

                    <div class="edit-group">
                        <label>Upload New Photo (Maximum 2 MB)</label>
                        <input type="file" name="photo" accept="image/*">
                    </div>

                </div>
            </div>

            <!-- Document -->
            <div class="edit-section">
                <h3>Upload New Document</h3>

                <div class="edit-upload">

                    <div class="edit-grid">

                        <div class="edit-group">
                            <label>Document Name</label>
                            <input type="text" name="document_name"
                                value="{{ old('document_name') }}">
                        </div>

                        <div class="edit-group">
                            <label>File (Optional, Maximum 50 MB)</label>
                            <input type="file" name="document"
                                accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                    </div>

                </div>
            </div>

            <div class="edit-actions">

                <a href="{{ route('students.index') }}" class="back-btn">
                    Cancel
                </a>

                <button type="submit" class="update-btn">
                    Update Student
                </button>

            </div>

        </form>

    </div>

    <!-- Uploaded Documents -->
    <div class="edit-card">

        <div class="edit-section">
            <h3>Uploaded Documents</h3>

            @forelse ($student->documents as $document)

                <div class="document-item">

                    <span>{{ $document->document_name }}</span>

                    <form action="{{ route('documents.destroy', $document) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this document?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete-btn">
                            Delete
                        </button>

                    </form>

                </div>

            @empty

                <p>No document uploaded.</p>

            @endforelse

        </div>

    </div>

    <!-- Enrollment -->
    <div class="edit-card">

        <div class="edit-section">

            <h3>Enrollment - Add / Drop Course</h3>

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('students.enrollments.store', $student) }}"
                  method="POST"
                  class="enrollment-form">

                @csrf

                <select name="semester_id" required>
                    <option value="">Select Semester</option>

                    @foreach ($semesters as $semester)
                        <option value="{{ $semester->id }}">
                            {{ $semester->semester_name }}
                        </option>
                    @endforeach

                </select>

                <select name="course_id" required>
                    <option value="">Select Course</option>

                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}">
                            {{ $course->course_code }} - {{ $course->course_name }}
                        </option>
                    @endforeach

                </select>

                <button type="submit" class="add-course-btn">
                    + Add Course
                </button>

            </form>

            <!-- Enrollment Table -->
            <div class="edit-table-wrapper">

                <table class="edit-table">

                    <thead>
                        <tr>
                            <th>Semester</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($student->enrollments as $enrollment)

                            <tr>

                                <td>
                                    {{ $enrollment->semester->semester_name }}
                                </td>

                                <td>
                                    {{ $enrollment->course->course_code }}
                                    -
                                    {{ $enrollment->course->course_name }}
                                </td>

                                <td>
                                    <span class="status-badge">
                                        {{ $enrollment->status }}
                                    </span>
                                </td>

                                <td>

                                    @if ($enrollment->status === 'enrolled')

                                        <form action="{{ route('enrollments.drop', $enrollment) }}"
                                              method="POST"
                                              onsubmit="return confirm('Drop this course?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="drop-btn">
                                                Drop
                                            </button>

                                        </form>

                                    @else
                                        -
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" style="text-align:center;">
                                    No course enrolled.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <a href="{{ route('students.index') }}" class="back-btn">
        ← Back to Students
    </a>

</div>

</body>
</html>
