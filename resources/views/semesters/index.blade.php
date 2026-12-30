<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semesters</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB] text-slate-800">

    <div class="max-w-5xl mx-auto px-5 py-10">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Semesters</h1>
                <p class="text-slate-500 mt-2">Manage academic semesters.</p>
            </div>

            <a href="{{ route('semesters.create') }}"
               class="inline-block text-center bg-red-600 text-white px-5 py-3 rounded-xl font-semibold hover:bg-red-700 transition">
                + Add Semester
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

        <!-- Semester Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Name</th>
                            <th class="px-6 py-4 font-semibold">Start Date</th>
                            <th class="px-6 py-4 font-semibold">End Date</th>
                            <th class="px-6 py-4 font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($semesters as $semester)
                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $semester->semester_name }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $semester->start_date->format('d-m-Y') }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $semester->end_date->format('d-m-Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        <a href="{{ route('semesters.edit', $semester) }}"
                                           class="text-blue-600 font-semibold hover:text-blue-800">
                                            Edit
                                        </a>

                                        <form action="{{ route('semesters.destroy', $semester) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this semester?')">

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
                                <td colspan="4" class="px-6 py-10 text-center text-slate-400">
                                    No semester found.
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
