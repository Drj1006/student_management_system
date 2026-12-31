
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Student Management System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 min-h-screen text-slate-800">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col">

            <div class="px-6 py-7 border-b border-slate-100">
                <h1 class="text-xl font-bold text-indigo-700">Student Portal</h1>
                <p class="text-xs text-slate-500 mt-1">Academic Management System</p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider px-3 mb-3">
                    Main Menu
                </p>

                <a href="{{ route('students.dashboard', $student->student_code) }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg bg-indigo-50 text-indigo-700 font-medium">
                    <span>▦</span> Dashboard
                </a>

                <a href="#profile"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>♙</span> My Profile
                </a>

                <a href="#courses"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>▤</span> My Courses
                </a>

                <a href="#attendance"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>✓</span> Attendance
                </a>

                <a href="#results"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>▥</span> My Results
                </a>

                <a href="#fees"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-indigo-700 transition">
                    <span>৳</span> Fee Status
                </a>

            </nav>

            <div class="p-5 border-t border-slate-100">
                <p class="text-xs text-slate-400">Student Management System</p>
            </div>

        </aside>


        <!-- Main Content -->
        <main class="flex-1 min-w-0">

            <!-- Topbar -->
            <header class="bg-white border-b border-slate-200 px-6 md:px-10 py-5 flex justify-between items-center">

                <div>
                    <h2 class="text-lg font-semibold">Student Dashboard</h2>
                    <p class="text-sm text-slate-500 mt-1">Welcome to your academic portal.</p>
                </div>

                <div class="flex items-center gap-3">
                    @if ($student->photo_path)
                        <img src="{{ asset('storage/' . $student->photo_path) }}"
                             alt="Student photo"
                             class="w-10 h-10 rounded-full object-cover border border-slate-200">
                    @else
                        <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-semibold">
                            {{ strtoupper(substr($student->first_name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold">
                            {{ $student->first_name }} {{ $student->last_name }}
                        </p>
                        <p class="text-xs text-slate-500">Student</p>
                    </div>
                </div>

            </header>


            <section class="p-6 md:p-10">

                <!-- Welcome -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold">
                        Welcome, {{ $student->first_name }}!
                    </h1>
                    <p class="text-sm text-slate-500 mt-2">
                        Here is an overview of your academic information.
                    </p>
                </div>


                <!-- Profile Section -->
                <div id="profile" class="bg-white border border-slate-200 rounded-xl p-6 mb-8">

                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            ♙
                        </div>
                        <h2 class="text-lg font-semibold">My Profile</h2>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start gap-6">

                        @if ($student->photo_path)
                            <img src="{{ asset('storage/' . $student->photo_path) }}"
                                 alt="Student photo"
                                 class="w-24 h-24 rounded-xl object-cover border border-slate-200">
                        @else
                            <div class="w-24 h-24 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center text-3xl font-bold">
                                {{ strtoupper(substr($student->first_name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 flex-1 w-full">

                            <div>
                                <p class="text-xs text-slate-400 mb-1">Student ID</p>
                                <p class="font-semibold text-sm">{{ $student->student_code }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-400 mb-1">Full Name</p>
                                <p class="font-semibold text-sm">
                                    {{ $student->first_name }} {{ $student->last_name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-400 mb-1">Department</p>
                                <p class="font-semibold text-sm">{{ $student->department }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-400 mb-1">Email Address</p>
                                <p class="font-semibold text-sm break-all">{{ $student->email }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-400 mb-1">Phone Number</p>
                                <p class="font-semibold text-sm">{{ $student->phone }}</p>
                            </div>

                        </div>

                    </div>
                </div>


                <!-- Courses, Attendance & Results -->
                <div id="courses" class="bg-white border border-slate-200 rounded-xl p-6 mb-8">

                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            ▤
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold">Academic Overview</h2>
                            <p class="text-xs text-slate-500">Your registered courses and academic performance</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">

                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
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

                            <tbody class="divide-y divide-slate-100">

                                @forelse ($enrollments as $enrollment)

                                    <tr class="hover:bg-slate-50 transition">

                                        <td class="px-4 py-4">
                                            {{ $enrollment->semester->semester_name }}
                                        </td>

                                        <td class="px-4 py-4">
                                            <p class="font-semibold text-slate-700">
                                                {{ $enrollment->course->course_code }}
                                            </p>
                                            <p class="text-xs text-slate-500 mt-1">
                                                {{ $enrollment->course->course_name }}
                                            </p>
                                        </td>

                                        <td class="px-4 py-4">
                                            {{ $enrollment->course->credit }}
                                        </td>

                                        <td class="px-4 py-4">
                                            @if ($enrollment->total_count)
                                                <span class="font-semibold text-indigo-700">
                                                    {{ round($enrollment->present_count / $enrollment->total_count * 100, 2) }}%
                                                </span>
                                                <p class="text-xs text-slate-400 mt-1">
                                                    {{ $enrollment->present_count }}/{{ $enrollment->total_count }}
                                                </p>
                                            @else
                                                <span class="text-slate-400">No class yet</span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-4">
                                            {{ $enrollment->result->marks ?? '-' }}
                                        </td>

                                        <td class="px-4 py-4">
                                            {{ $enrollment->result->grade ?? '-' }}
                                        </td>

                                        <td class="px-4 py-4">
                                            {{ $enrollment->result->grade_point ?? '-' }}
                                        </td>

                                        <td class="px-4 py-4">
                                            @if ($enrollment->result)
                                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                                    {{ $enrollment->result->status === 'Pass'
                                                        ? 'bg-emerald-50 text-emerald-700'
                                                        : 'bg-rose-50 text-rose-700' }}">
                                                    {{ $enrollment->result->status }}
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full text-xs bg-slate-100 text-slate-500">
                                                    Not published
                                                </span>
                                            @endif
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="px-4 py-10 text-center text-slate-400">
                                            No course registered yet.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>


                <!-- Fee Status -->
                <div id="fees" class="bg-white border border-slate-200 rounded-xl p-6">

                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            ৳
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold">Fee Status</h2>
                            <p class="text-xs text-slate-500">Overview of your semester payments</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="w-full text-sm text-left">

                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-4 font-semibold">Semester</th>
                                    <th class="px-4 py-4 font-semibold">Total Amount</th>
                                    <th class="px-4 py-4 font-semibold">Paid Amount</th>
                                    <th class="px-4 py-4 font-semibold">Due Amount</th>
                                    <th class="px-4 py-4 font-semibold">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @forelse ($fees as $fee)

                                    <tr class="hover:bg-slate-50 transition">

                                        <td class="px-4 py-4 font-medium">
                                            {{ $fee->semester->semester_name }}
                                        </td>

                                        <td class="px-4 py-4">
                                            {{ $fee->amount }}
                                        </td>

                                        <td class="px-4 py-4 text-emerald-600 font-medium">
                                            {{ $fee->paid_amount }}
                                        </td>

                                        <td class="px-4 py-4 text-rose-600 font-medium">
                                            {{ $fee->due_amount }}
                                        </td>

                                        <td class="px-4 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                                {{ strtolower($fee->status) === 'paid'
                                                    ? 'bg-emerald-50 text-emerald-700'
                                                    : 'bg-amber-50 text-amber-700' }}">
                                                {{ $fee->status }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="px-4 py-10 text-center text-slate-400">
                                            No fee record yet.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

            <footer class="px-6 md:px-10 py-5 text-center text-xs text-slate-400">
                Student Management System &copy; {{ date('Y') }}. All rights reserved.
            </footer>

        </main>

    </div>

</body>
</html>
