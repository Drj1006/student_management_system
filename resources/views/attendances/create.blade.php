<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Attendance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F9FB] min-h-screen py-10 px-4">

    <div class="max-w-5xl mx-auto space-y-6">

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">

            <h1 class="text-2xl font-semibold text-slate-900 mb-6">
                Take Attendance
            </h1>

            @if (session('success'))
                <p class="bg-green-50 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm">
                    {{ session('success') }}
                </p>
            @endif

            @foreach ($errors->all() as $error)
                <p class="text-red-600 text-sm mb-2">{{ $error }}</p>
            @endforeach

            <form action="{{ route('attendances.create') }}" method="GET" class="space-y-5">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Semester
                        </label>
                        <select
                            name="semester_id"
                            required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-700 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"
                        >
                            <option value="">Select Semester</option>
                            @foreach ($semesters as $semester)
                                <option value="{{ $semester->id }}" @selected(request('semester_id') == $semester->id)>
                                    {{ $semester->semester_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Course
                        </label>
                        <select
                            name="course_id"
                            required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-700 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"
                        >
                            <option value="">Select Course</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>
                                    {{ $course->course_code }} - {{ $course->course_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Attendance Date
                        </label>
                        <input
                            type="date"
                            name="attendance_date"
                            value="{{ request('attendance_date', now()->format('Y-m-d')) }}"
                            required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-700 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"
                        >
                    </div>

                </div>

                <button
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-medium transition"
                >
                    Show Students
                </button>

            </form>

        </div>

        @if ($enrollments->isNotEmpty())

            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">

                <h2 class="text-xl font-semibold text-slate-900 mb-6">
                    Student Attendance
                </h2>

                <form action="{{ route('attendances.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="semester_id" value="{{ request('semester_id') }}">
                    <input type="hidden" name="course_id" value="{{ request('course_id') }}">
                    <input type="hidden" name="attendance_date" value="{{ request('attendance_date') }}">

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">

                            <thead class="bg-slate-50 text-slate-600 text-sm">
                                <tr>
                                    <th class="px-4 py-4 font-semibold">Student ID</th>
                                    <th class="px-4 py-4 font-semibold">Name</th>
                                    <th class="px-4 py-4 font-semibold">Attendance</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 text-sm">

                                @foreach ($enrollments as $enrollment)

                                    @php
                                        $status = $enrollment->attendances->first()?->status ?? 'present';
                                    @endphp

                                    <tr class="hover:bg-slate-50">

                                        <td class="px-4 py-4 text-slate-700">
                                            {{ $enrollment->student->student_code }}
                                        </td>

                                        <td class="px-4 py-4 font-medium text-slate-800">
                                            {{ $enrollment->student->first_name }}
                                            {{ $enrollment->student->last_name }}
                                        </td>

                                        <td class="px-4 py-4">
                                            <div class="flex flex-wrap items-center gap-5">

                                                <label class="flex items-center gap-2 text-slate-700 cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        name="status[{{ $enrollment->id }}]"
                                                        value="present"
                                                        @checked($status === 'present')
                                                        class="accent-red-600 w-4 h-4"
                                                    >
                                                    Present
                                                </label>

                                                <label class="flex items-center gap-2 text-slate-700 cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        name="status[{{ $enrollment->id }}]"
                                                        value="absent"
                                                        @checked($status === 'absent')
                                                        class="accent-red-600 w-4 h-4"
                                                    >
                                                    Absent
                                                </label>

                                            </div>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    <button
                        type="submit"
                        class="mt-6 bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-medium transition"
                    >
                        Save Attendance
                    </button>

                </form>

            </div>

        @elseif (request('course_id'))

            <div class="bg-white border border-slate-200 rounded-2xl p-6 text-center">
                <p class="text-slate-500">
                    No students enrolled in this course.
                </p>
            </div>

        @endif

    </div>

</body>
</html>
