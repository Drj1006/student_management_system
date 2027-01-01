<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Student Management System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FFF9F4] min-h-screen text-[#39312D]">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-[#F1E5DA] hidden md:flex flex-col shrink-0">

        <!-- Logo -->
        <div class="px-7 py-7 border-b border-[#F5ECE5]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#EFA66F] rounded-xl flex items-center justify-center text-white text-xl font-bold">
                    S
                </div>

                <div>
                    <h1 class="text-lg font-bold text-[#49362B]">
                        Student Portal
                    </h1>
                    <p class="text-[11px] text-[#A18C7D] tracking-wide">
                        MANAGEMENT SYSTEM
                    </p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-7 space-y-2">

            <p class="text-[10px] font-bold text-[#B4A397] uppercase tracking-[2px] px-4 mb-4">
                Main Menu
            </p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#FFF0E3] text-[#D47B39] font-semibold">
                <span class="text-lg">▦</span>
                <span class="text-sm">Overview</span>
            </a>

            <a href="{{ route('students.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#786A61] hover:bg-[#FFF6EF] hover:text-[#D47B39] transition">
                <span class="text-lg">♙</span>
                <span class="text-sm">Student Management</span>
            </a>

            <a href="{{ route('courses.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#786A61] hover:bg-[#FFF6EF] hover:text-[#D47B39] transition">
                <span class="text-lg">▤</span>
                <span class="text-sm">Course Management</span>
            </a>

            <a href="{{ route('semesters.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#786A61] hover:bg-[#FFF6EF] hover:text-[#D47B39] transition">
                <span class="text-lg">▣</span>
                <span class="text-sm">Semester Management</span>
            </a>

            <a href="{{ route('students.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#786A61] hover:bg-[#FFF6EF] hover:text-[#D47B39] transition">
                <span class="text-lg">⇄</span>
                <span class="text-sm">Enrollment</span>
            </a>

            <a href="{{ route('attendances.create') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#786A61] hover:bg-[#FFF6EF] hover:text-[#D47B39] transition">
                <span class="text-lg">✓</span>
                <span class="text-sm">Attendance</span>
            </a>

            <a href="{{ route('results.create') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#786A61] hover:bg-[#FFF6EF] hover:text-[#D47B39] transition">
                <span class="text-lg">▥</span>
                <span class="text-sm">Result Management</span>
            </a>

            <a href="{{ route('fees.create') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#786A61] hover:bg-[#FFF6EF] hover:text-[#D47B39] transition">
                <span class="text-lg">৳</span>
                <span class="text-sm">Fee Management</span>
            </a>

            <div class="pt-7">
                <p class="text-[10px] font-bold text-[#B4A397] uppercase tracking-[2px] px-4 mb-4">
                    Account
                </p>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-[#786A61] hover:bg-red-50 hover:text-red-600 transition text-left">
                        <span class="text-lg">↪</span>
                        <span class="text-sm">Logout</span>
                    </button>
                </form>
            </div>

        </nav>

        <!-- Sidebar Footer -->
        <div class="p-5">
            <div class="bg-[#FFF6EF] rounded-xl p-4">
                <p class="text-xs font-semibold text-[#A66A40]">
                    Student Portal
                </p>
                <p class="text-[11px] text-[#A18C7D] mt-1">
                    Academic Administration
                </p>
            </div>
        </div>

    </aside>


    <!-- Main Content -->
    <main class="flex-1 min-w-0">

        <!-- Topbar -->
        <header class="bg-white border-b border-[#F1E5DA] px-6 md:px-10 py-5 flex justify-between items-center">

            <div>
                <p class="text-xs text-[#A18C7D]">
                    Pages / Overview
                </p>
                <h2 class="text-xl font-bold text-[#49362B] mt-1">
                    Admin Dashboard
                </h2>
            </div>

            <div class="flex items-center gap-4">

                <button type="button"
                    class="w-10 h-10 rounded-xl border border-[#F1E5DA] text-[#A16E4D] hover:bg-[#FFF6EF]">
                    ♧
                </button>

                <div class="h-9 w-px bg-[#F1E5DA]"></div>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FCE3CF] text-[#C27642] flex items-center justify-center font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold text-[#49362B]">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-[#A18C7D]">
                            Administrator
                        </p>
                    </div>
                </div>

            </div>

        </header>


        <!-- Dashboard Body -->
        <section class="p-6 md:p-10">

            <!-- Welcome -->
            <div class="mb-9">
                <p class="text-sm font-medium text-[#D58B55]">
                    WELCOME BACK
                </p>

                <h1 class="text-3xl font-bold text-[#49362B] mt-2">
                    Hello, {{ auth()->user()->name }}!
                </h1>

                <p class="text-sm text-[#99877A] mt-2">
                    Here's what's happening with your institution today.
                </p>
            </div>


            <!-- Statistics -->
            <div class="mb-9">

                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-[#49362B]">
                            Overview Statistics
                        </h2>
                        <p class="text-xs text-[#A18C7D] mt-1">
                            A quick summary of your academic records.
                        </p>
                    </div>

                    <span class="text-xs text-[#A18C7D]">
                        Academic Overview
                    </span>
                </div>


                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    <!-- Students -->
                    <div class="bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:shadow-md transition">
                        <div class="flex justify-between items-center">
                            <div class="w-11 h-11 rounded-xl bg-[#FFF0E3] text-[#D8894E] flex items-center justify-center text-xl">
                                ♙
                            </div>
                            <span class="text-xs text-[#B29C8C]">01</span>
                        </div>

                        <p class="text-sm text-[#9A8779] mt-5">
                            Total Students
                        </p>

                        <h3 class="text-3xl font-bold text-[#49362B] mt-1">
                            {{ \App\Models\Student::count() }}
                        </h3>

                        <p class="text-xs text-[#B29C8C] mt-2">
                            Registered students
                        </p>
                    </div>


                    <!-- Courses -->
                    <div class="bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:shadow-md transition">
                        <div class="flex justify-between items-center">
                            <div class="w-11 h-11 rounded-xl bg-[#FDF2DF] text-[#C99A43] flex items-center justify-center text-xl">
                                ▤
                            </div>
                            <span class="text-xs text-[#B29C8C]">02</span>
                        </div>

                        <p class="text-sm text-[#9A8779] mt-5">
                            Total Courses
                        </p>

                        <h3 class="text-3xl font-bold text-[#49362B] mt-1">
                            {{ \App\Models\Course::count() }}
                        </h3>

                        <p class="text-xs text-[#B29C8C] mt-2">
                            Available courses
                        </p>
                    </div>


                    <!-- Semesters -->
                    <div class="bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:shadow-md transition">
                        <div class="flex justify-between items-center">
                            <div class="w-11 h-11 rounded-xl bg-[#FCEDE7] text-[#CD8066] flex items-center justify-center text-xl">
                                ▣
                            </div>
                            <span class="text-xs text-[#B29C8C]">03</span>
                        </div>

                        <p class="text-sm text-[#9A8779] mt-5">
                            Total Semesters
                        </p>

                        <h3 class="text-3xl font-bold text-[#49362B] mt-1">
                            {{ \App\Models\Semester::count() }}
                        </h3>

                        <p class="text-xs text-[#B29C8C] mt-2">
                            Academic semesters
                        </p>
                    </div>


                    <!-- Attendance -->
                    <div class="bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:shadow-md transition">
                        <div class="flex justify-between items-center">
                            <div class="w-11 h-11 rounded-xl bg-[#F1F1E5] text-[#8C9562] flex items-center justify-center text-xl">
                                ✓
                            </div>
                            <span class="text-xs text-[#B29C8C]">04</span>
                        </div>

                        <p class="text-sm text-[#9A8779] mt-5">
                            Attendance Records
                        </p>

                        <h3 class="text-3xl font-bold text-[#49362B] mt-1">
                            {{ \App\Models\Attendance::count() }}
                        </h3>

                        <p class="text-xs text-[#B29C8C] mt-2">
                            Recorded attendance entries
                        </p>
                    </div>

                </div>
            </div>


            <!-- Quick Access -->
            <div class="mb-9">

                <div class="mb-5">
                    <h2 class="text-lg font-bold text-[#49362B]">
                        Management Overview
                    </h2>
                    <p class="text-xs text-[#A18C7D] mt-1">
                        Access your administrative modules quickly.
                    </p>
                </div>


                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                    <!-- Students -->
                    <a href="{{ route('students.index') }}"
                       class="group bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:border-[#E8B184] hover:shadow-md transition">

                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-[#FFF0E3] text-[#D8894E] flex items-center justify-center text-2xl">
                                ♙
                            </div>
                            <span class="text-[#C4A58D] group-hover:text-[#D8894E] transition">↗</span>
                        </div>

                        <h3 class="font-bold text-[#49362B] mt-5">
                            Student Management
                        </h3>

                        <p class="text-sm text-[#99877A] mt-2 leading-relaxed">
                            Manage student admission, profiles and personal information.
                        </p>
                    </a>


                    <!-- Courses -->
                    <a href="{{ route('courses.index') }}"
                       class="group bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:border-[#E8B184] hover:shadow-md transition">

                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-[#FDF2DF] text-[#C99A43] flex items-center justify-center text-2xl">
                                ▤
                            </div>
                            <span class="text-[#C4A58D] group-hover:text-[#D8894E] transition">↗</span>
                        </div>

                        <h3 class="font-bold text-[#49362B] mt-5">
                            Course Management
                        </h3>

                        <p class="text-sm text-[#99877A] mt-2 leading-relaxed">
                            Create, update and manage academic courses.
                        </p>
                    </a>


                    <!-- Semesters -->
                    <a href="{{ route('semesters.index') }}"
                       class="group bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:border-[#E8B184] hover:shadow-md transition">

                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-[#FCEDE7] text-[#CD8066] flex items-center justify-center text-2xl">
                                ▣
                            </div>
                            <span class="text-[#C4A58D] group-hover:text-[#D8894E] transition">↗</span>
                        </div>

                        <h3 class="font-bold text-[#49362B] mt-5">
                            Semester Management
                        </h3>

                        <p class="text-sm text-[#99877A] mt-2 leading-relaxed">
                            Organize academic semesters and registration periods.
                        </p>
                    </a>


                    <!-- Enrollment -->
                    <a href="{{ route('students.index') }}"
                       class="group bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:border-[#E8B184] hover:shadow-md transition">

                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-[#EDF3F4] text-[#648E96] flex items-center justify-center text-2xl">
                                ⇄
                            </div>
                            <span class="text-[#C4A58D] group-hover:text-[#D8894E] transition">↗</span>
                        </div>

                        <h3 class="font-bold text-[#49362B] mt-5">
                            Enrollment Management
                        </h3>

                        <p class="text-sm text-[#99877A] mt-2 leading-relaxed">
                            Manage semester and course enrollment records.
                        </p>
                    </a>


                    <!-- Attendance -->
                    <a href="{{ route('attendances.create') }}"
                       class="group bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:border-[#E8B184] hover:shadow-md transition">

                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-[#F1F1E5] text-[#8C9562] flex items-center justify-center text-2xl">
                                ✓
                            </div>
                            <span class="text-[#C4A58D] group-hover:text-[#D8894E] transition">↗</span>
                        </div>

                        <h3 class="font-bold text-[#49362B] mt-5">
                            Attendance Management
                        </h3>

                        <p class="text-sm text-[#99877A] mt-2 leading-relaxed">
                            Record daily attendance and monitor student attendance.
                        </p>
                    </a>


                    <!-- Results -->
                    <a href="{{ route('results.create') }}"
                       class="group bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:border-[#E8B184] hover:shadow-md transition">

                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-[#F1EBF7] text-[#9273AD] flex items-center justify-center text-2xl">
                                ▥
                            </div>
                            <span class="text-[#C4A58D] group-hover:text-[#D8894E] transition">↗</span>
                        </div>

                        <h3 class="font-bold text-[#49362B] mt-5">
                            Result Management
                        </h3>

                        <p class="text-sm text-[#99877A] mt-2 leading-relaxed">
                            Manage student marks and academic results.
                        </p>
                    </a>


                    <!-- Fees -->
                    <a href="{{ route('fees.create') }}"
                       class="group bg-white border border-[#F1E5DA] rounded-2xl p-6 hover:border-[#E8B184] hover:shadow-md transition">

                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-[#FCEDE7] text-[#C77A4C] flex items-center justify-center text-2xl">
                                ৳
                            </div>
                            <span class="text-[#C4A58D] group-hover:text-[#D8894E] transition">↗</span>
                        </div>

                        <h3 class="font-bold text-[#49362B] mt-5">
                            Fee Management
                        </h3>

                        <p class="text-sm text-[#99877A] mt-2 leading-relaxed">
                            Track student payments and outstanding fees.
                        </p>
                    </a>

                </div>
            </div>


            <!-- Bottom Information -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                <div class="bg-white border border-[#F1E5DA] rounded-2xl p-6">
                    <h3 class="font-bold text-[#49362B]">
                        Academic Administration
                    </h3>

                    <p class="text-sm text-[#99877A] leading-relaxed mt-3">
                        Keep your institution organized by managing student records,
                        courses, semesters, attendance, results and fee information
                        from a centralized dashboard.
                    </p>

                    <div class="mt-5 pt-4 border-t border-[#F5ECE5] flex items-center justify-between">
                        <span class="text-xs text-[#A18C7D]">
                            Student Management System
                        </span>
                        <span class="text-xs font-semibold text-[#D8894E]">
                            Admin Panel
                        </span>
                    </div>
                </div>


                <div class="bg-[#F7E5D6] rounded-2xl p-6">
                    <p class="text-xs font-semibold text-[#B8794F] uppercase tracking-wider">
                        Administration Note
                    </p>

                    <h3 class="text-xl font-bold text-[#63432F] mt-3">
                        Everything in one place.
                    </h3>

                    <p class="text-sm text-[#936F56] mt-2 leading-relaxed">
                        Your central workspace for maintaining academic records
                        and monitoring institutional activities.
                    </p>

                    <div class="mt-5 text-3xl text-[#C58C63]">
                        ✦
                    </div>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
