<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB] text-slate-800">

    <div class="max-w-2xl mx-auto px-5 py-10">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900">Add Course</h1>
            <p class="text-slate-500 mt-2">Create a new academic course.</p>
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

            <form action="{{ route('courses.store') }}" method="POST">

                @csrf

                <!-- Course Code -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Course Code
                    </label>

                    <input
                        type="text"
                        name="course_code"
                        value="{{ old('course_code') }}"
                        placeholder="e.g. CSE101"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition"
                    >
                </div>

                <!-- Course Name -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Course Name
                    </label>

                    <input
                        type="text"
                        name="course_name"
                        value="{{ old('course_name') }}"
                        placeholder="Enter course name"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition"
                    >
                </div>

                <!-- Department -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Department
                    </label>

                    <input
                        type="text"
                        name="department"
                        value="{{ old('department') }}"
                        placeholder="Enter department"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition"
                    >
                </div>

                <!-- Credit -->
                <div class="mb-7">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Credit
                    </label>

                    <input
                        type="number"
                        step="0.5"
                        name="credit"
                        value="{{ old('credit') }}"
                        placeholder="e.g. 3.0"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition"
                    >
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">

                    <a href="{{ route('courses.index') }}"
                       class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition">
                        Back
                    </a>

                    <button
                        type="submit"
                        class="px-6 py-3 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 transition">
                        Save
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>