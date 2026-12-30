<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB] text-slate-800">

<div class="max-w-6xl mx-auto px-5 py-10">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-sm font-semibold text-red-600 mb-2">STUDENT MANAGEMENT</p>
            <h1 class="text-3xl font-bold text-slate-900">Edit Student</h1>
            <p class="text-slate-500 mt-2">
                Update student information and manage course enrollment.
            </p>
        </div>

        <a href="{{ route('students.index') }}"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 font-medium hover:bg-slate-50 transition">
            ← Back to Students
        </a>
    </div>

    @php
        $guardian = $student->guardians->first();
        $contact = $student->emergencyContacts->first();
    @endphp

    <!-- Main Student Form -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mb-7">

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold mb-2">Please fix the following errors:</p>
                @foreach ($errors->all() as $error)
                    <p class="text-sm">• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('students.update', $student) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- Student Information -->
            <div class="mb-9">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
                    <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 text-red-600 font-bold">01</span>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Student Information</h2>
                        <p class="text-sm text-slate-500">Update basic student details.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">First Name</label>
                        <input type="text" name="first_name"
                            value="{{ old('first_name', $student->first_name) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Last Name</label>
                        <input type="text" name="last_name"
                            value="{{ old('last_name', $student->last_name) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Gender</label>
                        <select name="gender"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 bg-white outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            <option value="">Select Gender</option>
                            <option value="Male" @selected(old('gender', $student->gender) == 'Male')>Male</option>
                            <option value="Female" @selected(old('gender', $student->gender) == 'Female')>Female</option>
                            <option value="Other" @selected(old('gender', $student->gender) == 'Other')>Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Phone</label>
                        <input type="text" name="phone"
                            value="{{ old('phone', $student->phone) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $student->email) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Department</label>
                        <input type="text" name="department"
                            value="{{ old('department', $student->department) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Address</label>
                        <input type="text" name="address"
                            value="{{ old('address', $student->address) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Admission Date</label>
                        <input type="date" name="admission_date"
                            value="{{ old('admission_date', $student->admission_date ? \Illuminate\Support\Carbon::parse($student->admission_date)->format('Y-m-d') : '') }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                </div>
            </div>

            <!-- Guardian Information -->
            <div class="mb-9">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
                    <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 text-red-600 font-bold">02</span>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Guardian Information</h2>
                        <p class="text-sm text-slate-500">Update guardian details.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">First Name</label>
                        <input type="text" name="guardian[first_name]"
                            value="{{ old('guardian.first_name', $guardian?->first_name) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Last Name</label>
                        <input type="text" name="guardian[last_name]"
                            value="{{ old('guardian.last_name', $guardian?->last_name) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Relation</label>
                        <input type="text" name="guardian[relation]"
                            value="{{ old('guardian.relation', $guardian?->relation) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Phone</label>
                        <input type="text" name="guardian[phone]"
                            value="{{ old('guardian.phone', $guardian?->phone) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Occupation</label>
                        <input type="text" name="guardian[occupation]"
                            value="{{ old('guardian.occupation', $guardian?->occupation) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Address</label>
                        <input type="text" name="guardian[address]"
                            value="{{ old('guardian.address', $guardian?->address) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="mb-9">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
                    <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 text-red-600 font-bold">03</span>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Emergency Contact</h2>
                        <p class="text-sm text-slate-500">Update emergency contact information.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">Name</label>
                        <input type="text" name="contact[name]"
                            value="{{ old('contact.name', $contact?->name) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Relation</label>
                        <input type="text" name="contact[relation]"
                            value="{{ old('contact.relation', $contact?->relation) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Phone</label>
                        <input type="text" name="contact[phone]"
                            value="{{ old('contact.phone', $contact?->phone) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Address</label>
                        <input type="text" name="contact[address]"
                            value="{{ old('contact.address', $contact?->address) }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                </div>
            </div>

            <!-- Student Photo -->
            <div class="mb-9">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
                    <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 text-red-600 font-bold">04</span>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Student Photo</h2>
                        <p class="text-sm text-slate-500">View or replace the student's photo.</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-6 items-start">

                    @if ($student->photo_path)
                        <div>
                            <p class="text-sm font-semibold mb-3">Current Photo</p>
                            <img src="{{ asset('storage/' . $student->photo_path) }}"
                                 alt="Current student photo"
                                 class="w-28 h-28 rounded-2xl object-cover border border-slate-200">
                        </div>
                    @endif

                    <div class="flex-1 w-full">
                        <label class="block text-sm font-semibold mb-2">Upload New Photo</label>
                        <input type="file" name="photo" accept="image/*"
                            class="w-full rounded-xl border border-slate-200 p-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-red-50 file:px-4 file:py-2 file:font-semibold file:text-red-600">
                        <p class="text-xs text-slate-400 mt-2">Maximum file size: 2 MB</p>
                    </div>

                </div>
            </div>

            <!-- New Document -->
            <div class="mb-9">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
                    <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 text-red-600 font-bold">05</span>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Upload New Document</h2>
                        <p class="text-sm text-slate-500">Add an additional student document.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">Document Name</label>
                        <input type="text" name="document_name"
                            value="{{ old('document_name') }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Choose File</label>
                        <input type="file" name="document"
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full rounded-xl border border-slate-200 p-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-red-50 file:px-3 file:py-2 file:font-semibold file:text-red-600">
                        <p class="text-xs text-slate-400 mt-2">Optional · Maximum 50 MB</p>
                    </div>

                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-slate-100 pt-6">

                <a href="{{ route('students.index') }}"
                   class="text-center px-6 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition">
                    Cancel
                </a>

                <button type="submit"
                    class="px-7 py-3 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 shadow-sm transition">
                    Update Student
                </button>

            </div>

        </form>
    </div>

    <!-- Uploaded Documents -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mb-7">

        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900">Uploaded Documents</h2>
            <p class="text-sm text-slate-500 mt-1">Manage the student's existing documents.</p>
        </div>

        <div class="space-y-3">

            @forelse ($student->documents as $document)

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center text-red-600 font-bold">
                            PDF
                        </div>

                        <span class="font-medium text-slate-700">
                            {{ $document->document_name }}
                        </span>
                    </div>

                    <form action="{{ route('documents.destroy', $document) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this document?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-red-50 text-red-600 text-sm font-semibold hover:bg-red-100 transition">
                            Delete
                        </button>

                    </form>

                </div>

            @empty

                <p class="text-center text-slate-400 py-8">
                    No document uploaded.
                </p>

            @endforelse

        </div>
    </div>

    <!-- Enrollment -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">

        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900">Course Enrollment</h2>
            <p class="text-sm text-slate-500 mt-1">Add or drop courses for this student.</p>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add Course Form -->
        <form action="{{ route('students.enrollments.store', $student) }}"
              method="POST"
              class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

            @csrf

            <select name="semester_id" required
                class="w-full rounded-xl border border-slate-200 px-4 py-3 bg-white outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                <option value="">Select Semester</option>

                @foreach ($semesters as $semester)
                    <option value="{{ $semester->id }}">
                        {{ $semester->semester_name }}
                    </option>
                @endforeach

            </select>

            <select name="course_id" required
                class="w-full rounded-xl border border-slate-200 px-4 py-3 bg-white outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">
                <option value="">Select Course</option>

                @foreach ($courses as $course)
                    <option value="{{ $course->id }}">
                        {{ $course->course_code }} - {{ $course->course_name }}
                    </option>
                @endforeach

            </select>

            <button type="submit"
                class="rounded-xl bg-red-600 text-white font-semibold px-5 py-3 hover:bg-red-700 transition">
                + Add Course
            </button>

        </form>

        <!-- Enrollment Table -->
        <div class="overflow-x-auto rounded-xl border border-slate-200">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Semester</th>
                        <th class="px-5 py-4 font-semibold">Course</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($student->enrollments as $enrollment)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-5 py-4 text-slate-600">
                                {{ $enrollment->semester->semester_name }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $enrollment->course->course_code }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $enrollment->course->course_name }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $enrollment->status === 'enrolled' ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">

                                @if ($enrollment->status === 'enrolled')

                                    <form action="{{ route('enrollments.drop', $enrollment) }}"
                                          method="POST"
                                          onsubmit="return confirm('Drop this course?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="px-4 py-2 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100 transition">
                                            Drop
                                        </button>

                                    </form>

                                @else
                                    <span class="text-slate-400">—</span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-slate-400">
                                No course enrolled.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="text-center mt-8">
        <a href="{{ route('students.index') }}"
           class="text-sm font-semibold text-slate-500 hover:text-red-600 transition">
            ← Back to Students
        </a>
    </div>

</div>

</body>
</html>
