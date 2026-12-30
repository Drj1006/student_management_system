<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marks Entry</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB] text-slate-800">

    <div class="max-w-6xl mx-auto px-5 py-10">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900">Marks Entry</h1>
            <p class="text-slate-500 mt-2">Enter and manage student examination results.</p>
        </div>

        <!-- Messages -->
        @if (session('success'))
            <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600">
                @foreach ($errors->all() as $error)
                    <p class="text-sm">• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Filter Form -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-7">

            <h2 class="text-lg font-bold text-slate-900 mb-5">
                Select Semester and Course
            </h2>

            <form action="{{ route('results.create') }}" method="GET"
                  class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Semester
                    </label>

                    <select name="semester_id" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 bg-white outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">

                        <option value="">Select Semester</option>

                        @foreach ($semesters as $semester)
                            <option value="{{ $semester->id }}"
                                @selected(request('semester_id') == $semester->id)>
                                {{ $semester->semester_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Course
                    </label>

                    <select name="course_id" required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 bg-white outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100">

                        <option value="">Select Course</option>

                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}"
                                @selected(request('course_id') == $course->id)>
                                {{ $course->course_code }} - {{ $course->course_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit"
                        class="w-full rounded-xl bg-red-600 text-white font-semibold px-5 py-3 hover:bg-red-700 transition">
                        Show Students
                    </button>
                </div>

            </form>

        </div>

        <!-- Student Marks Table -->
        @if ($enrollments->isNotEmpty())

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

                <h2 class="text-lg font-bold text-slate-900 mb-5">
                    Student Results
                </h2>

                <form action="{{ route('results.store') }}" method="POST">

                    @csrf

                    <input type="hidden" name="semester_id" value="{{ request('semester_id') }}">
                    <input type="hidden" name="course_id" value="{{ request('course_id') }}">

                    <div class="overflow-x-auto rounded-xl border border-slate-200">

                        <table class="w-full text-sm text-left">

                            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                                <tr>
                                    <th class="px-5 py-4 font-semibold">Student ID</th>
                                    <th class="px-5 py-4 font-semibold">Name</th>
                                    <th class="px-5 py-4 font-semibold">Marks</th>
                                    <th class="px-5 py-4 font-semibold">Grade</th>
                                    <th class="px-5 py-4 font-semibold">Grade Point</th>
                                    <th class="px-5 py-4 font-semibold">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @foreach ($enrollments as $enrollment)

                                    <tr class="hover:bg-slate-50 transition">

                                        <td class="px-5 py-4 font-medium text-slate-700">
                                            {{ $enrollment->student->student_code }}
                                        </td>

                                        <td class="px-5 py-4 font-semibold text-slate-800">
                                            {{ $enrollment->student->first_name }}
                                            {{ $enrollment->student->last_name }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                max="100"
                                                name="marks[{{ $enrollment->id }}]"
                                                value="{{ old('marks.' . $enrollment->id, $enrollment->result?->marks) }}"
                                                class="w-24 rounded-lg border border-slate-200 px-3 py-2 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"
                                            >
                                        </td>

                                        <td class="px-5 py-4 text-slate-600">
                                            {{ $enrollment->result?->grade ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4 text-slate-600">
                                            {{ $enrollment->result?->grade_point ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4 text-slate-600">
                                            {{ $enrollment->result?->status ?? '-' }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="flex justify-end mt-6">

                        <button type="submit"
                            class="px-7 py-3 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 transition">
                            Save Result
                        </button>

                    </div>

                </form>

            </div>

        @elseif (request('course_id'))

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-10 text-center">
                <p class="text-slate-500">No students enrolled in this course.</p>
            </div>

        @endif

    </div>

</body>
</html>
