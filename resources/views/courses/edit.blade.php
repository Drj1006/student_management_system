<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F9FB] min-h-screen py-10 px-4">

    <div class="max-w-xl mx-auto">

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">

            <h1 class="text-2xl font-semibold text-slate-900 mb-6">
                Edit Course
            </h1>

            @foreach ($errors->all() as $error)
                <p class="text-red-600 text-sm mb-2">{{ $error }}</p>
            @endforeach

            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Course Code
                    </label>
                    <input
                        type="text"
                        name="course_code"
                        value="{{ old('course_code', $course->course_code) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-800 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Course Name
                    </label>
                    <input
                        type="text"
                        name="course_name"
                        value="{{ old('course_name', $course->course_name) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-800 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Department
                    </label>
                    <input
                        type="text"
                        name="department"
                        value="{{ old('department', $course->department) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-800 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Credit
                    </label>
                    <input
                        type="number"
                        name="credit"
                        value="{{ old('credit', $course->credit) }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-slate-800 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"
                    >
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button
                        type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-medium transition"
                    >
                        Update
                    </button>

                    <a
                        href="{{ route('courses.index') }}"
                        class="text-slate-600 hover:text-red-600 font-medium"
                    >
                        Back
                    </a>
                </div>

            </form>

        </div>

    </div>

</body>
</html>
