<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB] text-slate-800">

    <div class="max-w-5xl mx-auto px-5 py-10">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>
                <h1 class="text-3xl font-bold text-slate-900">Courses</h1>
                <p class="text-slate-500 mt-2">Manage academic courses.</p>
            </div>

            <a href="{{ route('courses.create') }}"
               class="inline-block text-center bg-red-600 text-white px-5 py-3 rounded-xl font-semibold hover:bg-red-700 transition">
                + Add Course
            </a>

        </div>

        <!-- Messages -->
        @if (session('success'))
            <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <!-- Course Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Code</th>
                            <th class="px-6 py-4 font-semibold">Name</th>
                            <th class="px-6 py-4 font-semibold">Department</th>
                            <th class="px-6 py-4 font-semibold">Credit</th>
                            <th class="px-6 py-4 font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($courses as $course)

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $course->course_code }}
                                </td>

                                <td class="px-6 py-4 text-slate-700">
                                    {{ $course->course_name }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $course->department }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $course->credit }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        <a href="{{ route('courses.edit', $course) }}"
                                           class="text-blue-600 font-semibold hover:text-blue-800">
                                            Edit
                                        </a>

                                        <form action="{{ route('courses.destroy', $course) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="text-red-600 font-semibold hover:text-red-800">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                    No course found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>
</html>
