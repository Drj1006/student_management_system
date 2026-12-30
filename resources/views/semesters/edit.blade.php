<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Semester</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB] text-slate-800">

    <div class="max-w-2xl mx-auto px-5 py-10">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900">Edit Semester</h1>
            <p class="text-slate-500 mt-2">Update semester information.</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('semesters.update', $semester) }}" method="POST">

                @csrf
                @method('PUT')

                <!-- Semester Name -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Semester Name
                    </label>

                    <input
                        type="text"
                        name="semester_name"
                        value="{{ old('semester_name', $semester->semester_name) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition"
                    >
                </div>

                <!-- Start Date -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Start Date
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        value="{{ old('start_date', $semester->start_date->format('Y-m-d')) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition"
                    >
                </div>

                <!-- End Date -->
                <div class="mb-7">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        End Date
                    </label>

                    <input
                        type="date"
                        name="end_date"
                        value="{{ old('end_date', $semester->end_date->format('Y-m-d')) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition"
                    >
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">

                    <a href="{{ route('semesters.index') }}"
                       class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition">
                        Back
                    </a>

                    <button
                        type="submit"
                        class="px-6 py-3 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 transition">
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>