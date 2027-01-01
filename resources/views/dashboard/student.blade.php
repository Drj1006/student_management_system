<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Student Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FFF9F2] min-h-screen font-[Inter] text-stone-700 antialiased">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 shrink-0 hidden md:flex flex-col bg-white/90 backdrop-blur border-r border-orange-100/70">

            <div class="px-7 py-7 border-b border-orange-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-400 to-orange-600 shadow-lg shadow-orange-200 flex items-center justify-center text-white text-lg font-bold font-[Playfair_Display]">
                        S
                    </div>
                    <div>
                        <h1 class="font-[Playfair_Display] text-lg font-bold text-stone-900 leading-tight">Student Portal</h1>
                        <p class="text-[10px] tracking-[0.2em] text-stone-400 uppercase">Management System</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 py-7 overflow-y-auto">

                <p class="text-[10px] font-semibold text-stone-400 uppercase tracking-[0.2em] px-4 mb-4">
                    Main Menu
                </p>

                <div class="space-y-1">
                    <a href="{{ route('students.dashboard', $student->student_code) }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-orange-50 to-amber-50 text-orange-600 font-semibold ring-1 ring-orange-100 shadow-sm">
                        <span class="w-7 h-7 rounded-lg bg-white flex items-center justify-center text-sm shadow-sm">▦</span>
                        <span class="text-sm">Dashboard</span>
                    </a>

                    <a href="#profile"
                       class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                        <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">♙</span>
                        <span class="text-sm font-medium">My Profile</span>
                    </a>

                    <a href="#courses"
                       class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                        <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">▤</span>
                        <span class="text-sm font-medium">My Courses</span>
                    </a>

                    <a href="#attendance"
                       class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                        <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">✓</span>
                        <span class="text-sm font-medium">Attendance</span>
                    </a>

                    <a href="#results"
                       class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                        <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">▥</span>
                        <span class="text-sm font-medium">My Results</span>
                    </a>

                    <a href="#fees"
                       class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                        <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">৳</span>
                        <span class="text-sm font-medium">Fee Status</span>
                    </a>
                </div>

            </nav>

            <div class="p-5">
                <div class="rounded-2xl p-4 bg-gradient-to-br from-orange-50 to-amber-100/60 ring-1 ring-orange-100">
                    <p class="text-xs font-semibold text-orange-700">Student Portal</p>
                    <p class="text-[11px] text-stone-500 mt-1">Academic Management System</p>
                </div>
            </div>

        </aside>


        <!-- Main Content -->
        <main class="flex-1 min-w-0">

            <!-- Topbar -->
            <header class="sticky top-0 z-10 bg-white/80 backdrop-blur border-b border-orange-100/70 px-6 md:px-10 py-5 flex justify-between items-center">

                <div>
                    <p class="text-xs text-stone-400">Pages / Dashboard</p>
                    <h2 class="font-[Playfair_Display] text-xl font-bold text-stone-900 mt-1">Student Dashboard</h2>
                </div>

                <div class="flex items-center gap-3">
                    @if ($student->photo_path)
                        <img src="{{ asset('storage/' . $student->photo_path) }}"
                             alt="Student photo"
                             class="w-10 h-10 rounded-full object-cover ring-2 ring-orange-100 shadow-sm">
                    @else
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-200 to-amber-200 text-orange-700 flex items-center justify-center font-bold shadow-sm">
                            {{ strtoupper(substr($student->first_name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold text-stone-800">
                            {{ $student->first_name }} {{ $student->last_name }}
                        </p>
                        <p class="text-xs text-stone-400">Student</p>
                    </div>
                </div>

            </header>


            <section class="p-6 md:p-10 space-y-8">

                <!-- Welcome Banner -->
                <div class="relative overflow-hidden rounded-[28px] bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400 p-8 md:p-10 shadow-xl shadow-orange-200/60 text-white">
                    <div class="pointer-events-none absolute -top-16 -right-10 w-64 h-64 rounded-full bg-white/15 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-20 right-32 w-48 h-48 rounded-full bg-white/10 blur-2xl"></div>

                    <div class="relative">
                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-orange-100">Welcome back</p>
                        <h1 class="font-[Playfair_Display] text-3xl md:text-4xl font-bold mt-3">
                            Welcome, {{ $student->first_name }}!
                        </h1>
                        <p class="text-sm text-orange-50/90 mt-3 max-w-xl leading-relaxed">
                            Here is an overview of your academic information.
                        </p>
                    </div>
                </div>


                <!-- Profile Section -->
                <div id="profile" class="bg-white rounded-2xl p-7 ring-1 ring-orange-100/70 shadow-sm">

                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-100 to-orange-50 text-orange-600 flex items-center justify-center ring-1 ring-orange-100">
                            ♙
                        </div>
                        <h2 class="font-[Playfair_Display] text-xl font-bold text-stone-900">My Profile</h2>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start gap-6">

                        @if ($student->photo_path)
                            <img src="{{ asset('storage/' . $student->photo_path) }}"
                                 alt="Student photo"
                                 class="w-24 h-24 rounded-2xl object-cover ring-1 ring-orange-100 shadow-md">
                        @else
                            <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-orange-200 to-amber-100 text-orange-700 flex items-center justify-center text-3xl font-bold font-[Playfair_Display] shadow-md">
                                {{ strtoupper(substr($student->first_name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 flex-1 w-full">

                            <div class="rounded-xl bg-orange-50/50 ring-1 ring-orange-100/60 p-4">
                                <p class="text-[11px] uppercase tracking-wider text-stone-400 mb-1">Student ID</p>
                                <p class="font-semibold text-sm text-stone-800">{{ $student->student_code }}</p>
                            </div>

                            <div class="rounded-xl bg-orange-50/50 ring-1 ring-orange-100/60 p-4">
                                <p class="text-[11px] uppercase tracking-wider text-stone-400 mb-1">Full Name</p>
                                <p class="font-semibold text-sm text-stone-800">
                                    {{ $student->first_name }} {{ $student->last_name }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-orange-50/50 ring-1 ring-orange-100/60 p-4">
                                <p class="text-[11px] uppercase tracking-wider text-stone-400 mb-1">Department</p>
                                <p class="font-semibold text-sm text-stone-800">{{ $student->department }}</p>
                            </div>

                            <div class="rounded-xl bg-orange-50/50 ring-1 ring-orange-100/60 p-4">
                                <p class="text-[11px] uppercase tracking-wider text-stone-400 mb-1">Email Address</p>
                                <p class="font-semibold text-sm text-stone-800 break-all">{{ $student->email }}</p>
                            </div>

                            <div class="rounded-xl bg-orange-50/50 ring-1 ring-orange-100/60 p-4">
                                <p class="text-[11px] uppercase tracking-wider text-stone-400 mb-1">Phone Number</p>
                                <p class="font-semibold text-sm text-stone-800">{{ $student->phone }}</p>
                            </div>

                        </div>

                    </div>
                </div>


                <!-- Academic Overview -->
                <div id="courses" class="bg-white rounded-2xl p-7 ring-1 ring-orange-100/70 shadow-sm">

                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-100 to-amber-50 text-amber-600 flex items-center justify-center ring-1 ring-amber-100">
                            ▤
                        </div>
                        <div>
                            <h2 class="font-[Playfair_Display] text-xl font-bold text-stone-900">Academic Overview</h2>
                            <p class="text-xs text-stone-400 mt-0.5">Your registered courses and academic performance</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl ring-1 ring-orange-100/60">
                        <table class="w-full text-sm text-left">

                            <thead class="bg-orange-50/70 text-stone-500 text-[11px] uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-4 font-semibold">Semester</th>
                                    <th class="px-4 py-4 font-semibold">Course</th>
                                    <th class="px-4 py-4 font-semibold">Credit</th>
                                    <th id="attendance" class="px-4 py-4 font-semibold">Attendance</th>
                                    <th id="results" class="px-4 py-4 font-semibold">Marks</th>
                                    <th class="px-4 py-4 font-semibold">Grade</th>
                                    <th class="px-4 py-4 font-semibold">Grade Point</th>
                                    <th class="px-4 py-4 font-semibold">Result</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-orange-50">

                                @forelse ($enrollments as $enrollment)

                                    <tr class="hover:bg-orange-50/40 transition">

                                        <td class="px-4 py-4 text-stone-600">
                                            {{ $enrollment->semester->semester_name }}
                                        </td>

                                        <td class="px-4 py-4">
                                            <p class="font-semibold text-stone-800">
                                                {{ $enrollment->course->course_code }}
                                            </p>
                                            <p class="text-xs text-stone-500 mt-1">
                                                {{ $enrollment->course->course_name }}
                                            </p>
                                        </td>

                                        <td class="px-4 py-4 text-stone-600">
                                            {{ $enrollment->course->credit }}
                                        </td>

                                        <td class="px-4 py-4">
                                            @if ($enrollment->total_count)
                                                <span class="font-semibold text-orange-600">
                                                    {{ round($enrollment->present_count / $enrollment->total_count * 100, 2) }}%
                                                </span>
                                                <p class="text-xs text-stone-400 mt-1">
                                                    {{ $enrollment->present_count }}/{{ $enrollment->total_count }}
                                                </p>
                                            @else
                                                <span class="text-stone-400">No class yet</span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-4 text-stone-700">
                                            {{ $enrollment->result->marks ?? '-' }}
                                        </td>

                                        <td class="px-4 py-4 text-stone-700">
                                            {{ $enrollment->result->grade ?? '-' }}
                                        </td>

                                        <td class="px-4 py-4 text-stone-700">
                                            {{ $enrollment->result->grade_point ?? '-' }}
                                        </td>

                                        <td class="px-4 py-4">
                                            @if ($enrollment->result)
                                                <span class="px-3 py-1 rounded-full text-xs font-medium ring-1
                                                    {{ $enrollment->result->status === 'Pass'
                                                        ? 'bg-emerald-50 text-emerald-700 ring-emerald-100'
                                                        : 'bg-rose-50 text-rose-700 ring-rose-100' }}">
                                                    {{ $enrollment->result->status }}
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full text-xs bg-stone-100 text-stone-500 ring-1 ring-stone-200">
                                                    Not published
                                                </span>
                                            @endif
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="px-4 py-12 text-center text-stone-400">
                                            No course registered yet.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>


                <!-- Fee Status -->
                <div id="fees" class="bg-white rounded-2xl p-7 ring-1 ring-orange-100/70 shadow-sm">

                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-100 to-emerald-50 text-emerald-600 flex items-center justify-center ring-1 ring-emerald-100">
                            ৳
                        </div>
                        <div>
                            <h2 class="font-[Playfair_Display] text-xl font-bold text-stone-900">Fee Status</h2>
                            <p class="text-xs text-stone-400 mt-0.5">Overview of your semester payments</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl ring-1 ring-orange-100/60">

                        <table class="w-full text-sm text-left">

                            <thead class="bg-orange-50/70 text-stone-500 text-[11px] uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-4 font-semibold">Semester</th>
                                    <th class="px-4 py-4 font-semibold">Total Amount</th>
                                    <th class="px-4 py-4 font-semibold">Paid Amount</th>
                                    <th class="px-4 py-4 font-semibold">Due Amount</th>
                                    <th class="px-4 py-4 font-semibold">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-orange-50">

                                @forelse ($fees as $fee)

                                    <tr class="hover:bg-orange-50/40 transition">

                                        <td class="px-4 py-4 font-medium text-stone-800">
                                            {{ $fee->semester->semester_name }}
                                        </td>

                                        <td class="px-4 py-4 text-stone-600">
                                            {{ $fee->amount }}
                                        </td>

                                        <td class="px-4 py-4 text-emerald-600 font-semibold">
                                            {{ $fee->paid_amount }}
                                        </td>

                                        <td class="px-4 py-4 text-rose-600 font-semibold">
                                            {{ $fee->due_amount }}
                                        </td>

                                        <td class="px-4 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-medium ring-1
                                                {{ strtolower($fee->status) === 'paid'
                                                    ? 'bg-emerald-50 text-emerald-700 ring-emerald-100'
                                                    : 'bg-amber-50 text-amber-700 ring-amber-100' }}">
                                                {{ $fee->status }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="px-4 py-12 text-center text-stone-400">
                                            No fee record yet.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

            <footer class="px-6 md:px-10 py-6 text-center text-xs text-stone-400">
                Student Management System &copy; {{ date('Y') }}. All rights reserved.
            </footer>

        </main>

    </div>

</body>
</html>