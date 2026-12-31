
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Student Management System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 min-h-screen text-slate-800">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col">

            <div class="px-6 py-7 border-b border-slate-100">
                <h1 class="text-xl font-bold text-indigo-700">
                    Student Portal
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Management System
                </p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider px-3 mb-3">
                    Main Menu
                </p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg bg-indigo-50 text-indigo-700 font-medium">
                    <span>▦</span>
                    Dashboard
                </a>

                <a href="{{ route('students.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>♙</span>
                    Student Management
                </a>

                <a href="{{ route('courses.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>▤</span>
                    Course Management
                </a>

                <a href="{{ route('semesters.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>▣</span>
                    Semester Management
                </a>

                <a href="{{ route('students.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>⇄</span>
                    Enrollment Management
                </a>

                <a href="{{ route('attendances.create') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>✓</span>
                    Attendance Management
                </a>

                <a href="{{ route('results.create') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>▥</span>
                    Result Management
                </a>

                <a href="{{ route('fees.create') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>৳</span>
                    Fee Management
                </a>

            </nav>

            <div class="p-5 border-t border-slate-100">
                <p class="text-xs text-slate-400">
                    Student Management System
                </p>
            </div>

        </aside>


        <!-- Main Content -->
        <main class="flex-1">

            <!-- Topbar -->
            <header class="bg-white border-b border-slate-200 px-6 md:px-10 py-5 flex justify-between items-center">

                <div>
                    <h2 class="text-lg font-semibold text-slate-800">
                        Admin Dashboard
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Welcome to your management portal.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-semibold">
                        A
                    </div>

                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold text-slate-800">Administrator</p>
                        <p class="text-xs text-slate-500">Admin</p>
                    </div>
                </div>

            </header>


            <!-- Dashboard Content -->
            <section class="p-6 md:p-10">

                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-slate-800">
                        Welcome, Admin
                    </h1>
                    <p class="text-sm text-slate-500 mt-2">
                        Manage students and academic activities from one place.
                    </p>
                </div>


                <!-- Management Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    <!-- Students -->
                    <a href="{{ route('students.index') }}"
                       class="bg-white border border-slate-200 rounded-xl p-6 hover:border-indigo-300 hover:shadow-md transition">

                        <div class="w-11 h-11 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl mb-5">
                            ♙
                        </div>

                        <h3 class="font-semibold text-slate-800">
                            Student Management
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Manage student admission, profiles and personal information.
                        </p>

                    </a>


                    <!-- Courses -->
                    <a href="{{ route('courses.index') }}"
                       class="bg-white border border-slate-200 rounded-xl p-6 hover:border-indigo-300 hover:shadow-md transition">

                        <div class="w-11 h-11 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-5">
                            ▤
                        </div>

                        <h3 class="font-semibold text-slate-800">
                            Course Management
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Create, update and manage academic courses.
                        </p>

                    </a>


                    <!-- Semesters -->
                    <a href="{{ route('semesters.index') }}"
                       class="bg-white border border-slate-200 rounded-xl p-6 hover:border-indigo-300 hover:shadow-md transition">

                        <div class="w-11 h-11 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-5">
                            ▣
                        </div>

                        <h3 class="font-semibold text-slate-800">
                            Semester Management
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Organize academic semesters and registration periods.
                        </p>

                    </a>


                    <!-- Enrollment -->
                    <a href="{{ route('students.index') }}"
                       class="bg-white border border-slate-200 rounded-xl p-6 hover:border-indigo-300 hover:shadow-md transition">

                        <div class="w-11 h-11 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-xl mb-5">
                            ⇄
                        </div>

                        <h3 class="font-semibold text-slate-800">
                            Enrollment Management
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Manage semester and course enrollment records.
                        </p>

                    </a>


                    <!-- Attendance -->
                    <a href="{{ route('attendances.create') }}"
                       class="bg-white border border-slate-200 rounded-xl p-6 hover:border-indigo-300 hover:shadow-md transition">

                        <div class="w-11 h-11 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xl mb-5">
                            ✓
                        </div>

                        <h3 class="font-semibold text-slate-800">
                            Attendance Management
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Record daily attendance and monitor attendance reports.
                        </p>

                    </a>


                    <!-- Results -->
                    <a href="{{ route('results.create') }}"
                       class="bg-white border border-slate-200 rounded-xl p-6 hover:border-indigo-300 hover:shadow-md transition">

                        <div class="w-11 h-11 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center text-xl mb-5">
                            ▥
                        </div>

                        <h3 class="font-semibold text-slate-800">
                            Result Management
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Manage student marks and academic results.
                        </p>

                    </a>


                    <!-- Fees -->
                    <a href="{{ route('fees.create') }}"
                       class="bg-white border border-slate-200 rounded-xl p-6 hover:border-indigo-300 hover:shadow-md transition">

                        <div class="w-11 h-11 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center text-xl mb-5">
                            ৳
                        </div>

                        <h3 class="font-semibold text-slate-800">
                            Fee Management
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Track student payments and outstanding fees.
                        </p>

                    </a>

                </div>

            </section>

        </main>

    </div>

</body>
</html>
