<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F9FB] min-h-screen py-10 px-4">

    <div class="max-w-6xl mx-auto space-y-6">

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">

                <h1 class="text-2xl font-semibold text-slate-900">
                    Attendance Report
                </h1>

                <a
                    href="{{ route('attendances.create') }}"
                    class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl font-medium transition"
                >
                    Take Attendance
                </a>

            </div>

            <form action="{{ route('attendances.report') }}" method="GET" class="space-y-5">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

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

                </div>

                <button
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-medium transition"
                >
                    Show Report
                </button>

            </form>

        </div>

        @if ($enrollments->isNotEmpty())

            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">

                <h2 class="text-xl font-semibold text-slate-900 mb-6">
                    Student Attendance Summary
                </h2>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-slate-50 text-slate-600 text-sm">
                            <tr>
                                <th class="px-4 py-4 font-semibold">Student ID</th>
                                <th class="px-4 py-4 font-semibold">Name</th>
                                <th class="px-4 py-4 font-semibold">Total Classes</th>
                                <th class="px-4 py-4 font-semibold">Present</th>
                                <th class="px-4 py-4 font-semibold">Absent</th>
                                <th class="px-4 py-4 font-semibold">Percentage</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 text-sm">

                            @foreach ($enrollments as $enrollment)

                                <tr class="hover:bg-slate-50">

                                    <td class="px-4 py-4 text-slate-700">
                                        {{ $enrollment->student->student_code }}
                                    </td>

                                    <td class="px-4 py-4 font-medium text-slate-800">
                                        {{ $enrollment->student->first_name }}
                                        {{ $enrollment->student->last_name }}
                                    </td>

                                    <td class="px-4 py-4 text-slate-700">
                                        {{ $enrollment->total_count }}
                                    </td>

                                    <td class="px-4 py-4 text-green-600 font-medium">
                                        {{ $enrollment->present_count }}
                                    </td>

                                    <td class="px-4 py-4 text-red-600 font-medium">
                                        {{ $enrollment->total_count - $enrollment->present_count }}
                                    </td>

                                    <td class="px-4 py-4 font-medium text-slate-800">
                                        {{ $enrollment->total_count ? round($enrollment->present_count / $enrollment->total_count * 100, 1) . '%' : 'N/A' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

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