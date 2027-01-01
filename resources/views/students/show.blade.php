<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Details | Student Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB] font-sans text-slate-800 antialiased">

    <div class="mx-auto max-w-6xl px-5 py-10 sm:px-8 lg:px-10">

        {{-- Header --}}
        <div class="mb-8">

            <a href="{{ route('students.index') }}"
               class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-red-600">
                <span class="text-lg">←</span>
                Back to Students
            </a>

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

                <div>
                    <div class="mb-3 flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">
                            Academic Management
                        </p>
                    </div>

                    <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                        Student Details
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        View complete student profile and academic information.
                    </p>
                </div>

                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-5 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-red-600">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke-width="1.7"
                         stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 0 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                    </svg>

                    Edit Student
                </a>

            </div>

        </div>


        {{-- Student Profile Card --}}
        <div class="mb-6 overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-sm">

            <div class="h-2 bg-gradient-to-r from-slate-900 via-slate-700 to-red-500"></div>

            <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:p-8">

                {{-- Profile Photo --}}
                <div class="shrink-0">

                    @if ($student->photo_path)

                        <img src="{{ asset('storage/' . $student->photo_path) }}"
                             alt="Student photo"
                             class="h-24 w-24 rounded-xl border border-slate-200 object-cover shadow-sm">

                    @else

                        <div class="flex h-24 w-24 items-center justify-center rounded-xl bg-slate-100 text-2xl font-semibold text-slate-500 ring-1 ring-slate-200">

                            {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}

                        </div>

                    @endif

                </div>


                {{-- Basic Profile --}}
                <div class="min-w-0 flex-1">

                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Student Profile
                    </p>

                    <h2 class="mt-2 text-2xl font-semibold text-slate-900">
                        {{ $student->first_name }} {{ $student->last_name }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $student->email }}
                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-2">

                        <span class="rounded-md bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                            ID: {{ $student->student_code }}
                        </span>

                        <span class="rounded-md bg-red-50 px-3 py-1.5 text-xs font-medium text-red-600">
                            {{ $student->department }}
                        </span>

                    </div>

                </div>

                @if (session('temp_password'))
    <div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-5">

        <h3 class="text-lg font-semibold text-green-800">
            Student Login Credentials
        </h3>

        <p class="mt-1 text-sm text-green-700">
            Please share these login details with the student.
        </p>

        <div class="mt-4 space-y-3">

            <div>
                <p class="text-xs font-medium text-slate-500">Login Email</p>
                <p class="font-medium text-slate-800">
                    {{ $student->email }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Temporary Password</p>
                <p class="font-semibold text-slate-800">
                    {{ session('temp_password') }}
                </p>
            </div>

        </div>
    </div>
@endif

            </div>

        </div>


        {{-- Personal Information --}}
        <div class="mb-6 rounded-xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 border-b border-slate-100 pb-4">

                <h3 class="text-base font-semibold text-slate-900">
                    Personal Information
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Student's personal and academic details
                </p>

            </div>


            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                @php
                    $personalInfo = [
                        'First Name' => $student->first_name,
                        'Last Name' => $student->last_name,
                        'Gender' => $student->gender,
                        'Phone Number' => $student->phone,
                        'Email Address' => $student->email,
                        'Address' => $student->address,
                        'Department' => $student->department,
                        'Admission Date' => $student->admission_date,
                    ];
                @endphp

                @foreach ($personalInfo as $label => $value)

                    <div>
                        <p class="mb-1.5 text-xs font-medium uppercase tracking-wider text-slate-400">
                            {{ $label }}
                        </p>

                        <p class="text-sm font-medium text-slate-700">
                            {{ $value ?: 'Not provided' }}
                        </p>
                    </div>

                @endforeach

            </div>

        </div>


        {{-- Guardian Information --}}
        <div class="mb-6 rounded-xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 border-b border-slate-100 pb-4">

                <h3 class="text-base font-semibold text-slate-900">
                    Guardian Information
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Registered guardian details
                </p>

            </div>


            @forelse ($student->guardians as $guardian)

                <div class="mb-4 rounded-lg border border-slate-100 bg-slate-50/60 p-5 last:mb-0">

                    <div class="mb-4 flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-sm font-semibold text-slate-600 ring-1 ring-slate-200">
                            {{ strtoupper(substr($guardian->first_name, 0, 1)) }}{{ strtoupper(substr($guardian->last_name, 0, 1)) }}
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $guardian->first_name }} {{ $guardian->last_name }}
                            </p>

                            <p class="mt-0.5 text-xs text-slate-400">
                                {{ $guardian->relation }}
                            </p>
                        </div>

                    </div>


                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                        <div>
                            <p class="text-xs text-slate-400">Phone</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">
                                {{ $guardian->phone ?: 'Not provided' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">Occupation</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">
                                {{ $guardian->occupation ?: 'Not provided' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">Address</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">
                                {{ $guardian->address ?: 'Not provided' }}
                            </p>
                        </div>

                    </div>

                </div>

            @empty

                <p class="rounded-lg bg-slate-50 px-5 py-8 text-center text-sm text-slate-400">
                    No guardian information added.
                </p>

            @endforelse

        </div>


        {{-- Emergency Contact --}}
        <div class="mb-6 rounded-xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 border-b border-slate-100 pb-4">

                <h3 class="text-base font-semibold text-slate-900">
                    Emergency Contacts
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Contact information for emergency situations
                </p>

            </div>


            @forelse ($student->emergencyContacts as $contact)

                <div class="mb-4 rounded-lg border border-slate-100 bg-slate-50/60 p-5 last:mb-0">

                    <div class="mb-4">
                        <p class="text-sm font-semibold text-slate-800">
                            {{ $contact->name }}
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ $contact->relation }}
                        </p>
                    </div>


                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <p class="text-xs text-slate-400">Phone</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">
                                {{ $contact->phone ?: 'Not provided' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">Address</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">
                                {{ $contact->address ?: 'Not provided' }}
                            </p>
                        </div>

                    </div>

                </div>

            @empty

                <p class="rounded-lg bg-slate-50 px-5 py-8 text-center text-sm text-slate-400">
                    No emergency contact added.
                </p>

            @endforelse

        </div>


        {{-- Registered Courses --}}
        <div class="mb-6 overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                <h3 class="text-base font-semibold text-slate-900">
                    Registered Courses
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Courses enrolled by this student
                </p>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full min-w-[600px] text-left">

                    <thead class="bg-slate-50/70">

                        <tr class="border-b border-slate-100">

                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Semester
                            </th>

                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Course Code
                            </th>

                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Course Name
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Credit
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse ($enrollments as $enrollment)

                            <tr class="transition hover:bg-slate-50/70">

                                <td class="px-6 py-4 text-sm font-medium text-slate-700">
                                    {{ $enrollment->semester->semester_name }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                        {{ $enrollment->course->course_code }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $enrollment->course->course_name }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700">
                                    {{ $enrollment->course->credit }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-400">
                                    No course registered yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Documents --}}
        <div class="mb-8 rounded-xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-6 border-b border-slate-100 pb-4">

                <h3 class="text-base font-semibold text-slate-900">
                    Student Documents
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Uploaded files and supporting documents
                </p>

            </div>


            @forelse ($student->documents as $document)

                <div class="mb-3 flex flex-col justify-between gap-3 rounded-lg border border-slate-100 bg-slate-50/60 p-4 sm:flex-row sm:items-center">

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-500">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke-width="1.5" stroke="currentColor"
                                 class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5A3.375 3.375 0 0 0 10.125 2.25H7.5m0 0H5.625C4.59 2.25 3.75 3.09 3.75 4.125v15.75c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V16.5a2.25 2.25 0 0 0-2.25-2.25H7.5Z"/>
                            </svg>

                        </div>

                        <div>
                            <p class="text-sm font-medium text-slate-800">
                                {{ $document->document_name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Student document
                            </p>
                        </div>

                    </div>


                    <a href="{{ route('documents.download', $document) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-md border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             fill="none" viewBox="0 0 24 24"
                             stroke-width="1.7" stroke="currentColor"
                             class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 16.5v2.25c0 1.243 1.007 2.25 2.25 2.25h13.5A2.25 2.25 0 0 0 21 18.75V16.5M7.5 10.5 12 15m0 0 4.5-4.5M12 15V3"/>
                        </svg>

                        Download

                    </a>

                </div>

            @empty

                <p class="rounded-lg bg-slate-50 px-5 py-8 text-center text-sm text-slate-400">
                    No documents uploaded.
                </p>

            @endforelse

        </div>


        {{-- Footer Actions --}}
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-6 sm:flex-row">

            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-6 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                Back to Students
            </a>

            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-6 py-3 text-sm font-medium text-white transition hover:bg-red-600">
                Edit Student
            </a>

        </div>


        {{-- Footer --}}
       

    </div>

</body>
</html>