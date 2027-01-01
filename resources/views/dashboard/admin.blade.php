<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Student Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FFF9F2] min-h-screen font-[Inter] text-stone-700 antialiased">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 shrink-0 hidden md:flex flex-col bg-white/90 backdrop-blur border-r border-orange-100/70">

        <!-- Logo -->
        <div class="px-7 py-7 border-b border-orange-50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-400 to-orange-600 shadow-lg shadow-orange-200 flex items-center justify-center text-white text-lg font-bold font-[Playfair_Display]">
                    S
                </div>
                <div>
                    <h1 class="font-[Playfair_Display] text-lg font-bold text-stone-900 leading-tight">
                        Student Portal
                    </h1>
                    <p class="text-[10px] tracking-[0.2em] text-stone-400 uppercase">
                        Management System
                    </p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-7 overflow-y-auto">

            <p class="text-[10px] font-semibold text-stone-400 uppercase tracking-[0.2em] px-4 mb-4">
                Main Menu
            </p>

            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-orange-50 to-amber-50 text-orange-600 font-semibold ring-1 ring-orange-100 shadow-sm">
                    <span class="w-7 h-7 rounded-lg bg-white flex items-center justify-center text-sm shadow-sm">▦</span>
                    <span class="text-sm">Overview</span>
                </a>

                <a href="{{ route('students.index') }}"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                    <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">♙</span>
                    <span class="text-sm font-medium">Student Management</span>
                </a>

                <a href="{{ route('courses.index') }}"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                    <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">▤</span>
                    <span class="text-sm font-medium">Course Management</span>
                </a>

                <a href="{{ route('semesters.index') }}"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                    <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">▣</span>
                    <span class="text-sm font-medium">Semester Management</span>
                </a>

                <a href="{{ route('students.index') }}"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                    <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">⇄</span>
                    <span class="text-sm font-medium">Enrollment</span>
                </a>

                <a href="{{ route('attendances.create') }}"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                    <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">✓</span>
                    <span class="text-sm font-medium">Attendance</span>
                </a>

                <a href="{{ route('results.create') }}"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                    <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">▥</span>
                    <span class="text-sm font-medium">Result Management</span>
                </a>

                <a href="{{ route('fees.create') }}"
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-orange-50/70 hover:text-orange-600 transition">
                    <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-500 group-hover:bg-white flex items-center justify-center text-sm transition">৳</span>
                    <span class="text-sm font-medium">Fee Management</span>
                </a>
            </div>

            <div class="pt-7">
                <p class="text-[10px] font-semibold text-stone-400 uppercase tracking-[0.2em] px-4 mb-4">
                    Account
                </p>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="group w-full flex items-center gap-3 px-4 py-3 rounded-xl text-stone-500 hover:bg-red-50 hover:text-red-600 transition text-left">
                        <span class="w-7 h-7 rounded-lg bg-stone-100 group-hover:bg-white flex items-center justify-center text-sm transition">↪</span>
                        <span class="text-sm font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-5">
            <div class="rounded-2xl p-4 bg-gradient-to-br from-orange-50 to-amber-100/60 ring-1 ring-orange-100">
                <p class="text-xs font-semibold text-orange-700">Student Portal</p>
                <p class="text-[11px] text-stone-500 mt-1">Academic Administration</p>
            </div>
        </div>
    </aside>


    <!-- Main Content -->
    <main class="flex-1 min-w-0">

        <!-- Topbar -->
        <header class="sticky top-0 z-10 bg-white/80 backdrop-blur border-b border-orange-100/70 px-6 md:px-10 py-5 flex justify-between items-center">

            <div>
                <p class="text-xs text-stone-400">Pages / Overview</p>
                <h2 class="font-[Playfair_Display] text-xl font-bold text-stone-900 mt-1">
                    Admin Dashboard
                </h2>
            </div>

            <div class="flex items-center gap-4">
                <button type="button"
                    class="w-10 h-10 rounded-xl bg-white ring-1 ring-orange-100 text-orange-500 hover:bg-orange-50 transition shadow-sm">
                    ♧
                </button>

                <div class="h-9 w-px bg-orange-100"></div>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-200 to-amber-200 text-orange-700 flex items-center justify-center font-bold shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold text-stone-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-stone-400">Administrator</p>
                    </div>
                </div>
            </div>
        </header>


        <!-- Dashboard Body -->
        <section class="p-6 md:p-10 space-y-10">

            <!-- Welcome Banner -->
            <div class="relative overflow-hidden rounded-[28px] bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400 p-8 md:p-10 shadow-xl shadow-orange-200/60 text-white">
                <div class="pointer-events-none absolute -top-16 -right-10 w-64 h-64 rounded-full bg-white/15 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-20 right-32 w-48 h-48 rounded-full bg-white/10 blur-2xl"></div>

                <div class="relative">
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-orange-100">
                        Welcome back
                    </p>
                    <h1 class="font-[Playfair_Display] text-3xl md:text-4xl font-bold mt-3">
                        Hello, {{ auth()->user()->name }}!
                    </h1>
                    <p class="text-sm text-orange-50/90 mt-3 max-w-xl leading-relaxed">
                        Here's what's happening with your institution today.
                    </p>
                </div>
            </div>


            <!-- Statistics -->
            @php
    $stats = [
        ['label' => 'Students',   'value' => \App\Models\Student::count(),    'color' => '#F97316'],
        ['label' => 'Courses',    'value' => \App\Models\Course::count(),     'color' => '#FBBF24'],
        ['label' => 'Semesters',  'value' => \App\Models\Semester::count(),   'color' => '#FB7185'],
        ['label' => 'Attendance', 'value' => \App\Models\Attendance::count(), 'color' => '#A3E635'],
    ];
    $total = collect($stats)->sum('value');
@endphp

<!-- Statistics -->
<div>
    <div class="flex justify-between items-end mb-5">
        <div>
            <h2 class="font-[Playfair_Display] text-xl font-bold text-stone-900">Overview Statistics</h2>
            <p class="text-xs text-stone-400 mt-1">A quick summary of your academic records.</p>
        </div>
        <span class="text-xs font-medium text-orange-600 bg-orange-50 ring-1 ring-orange-100 px-3 py-1 rounded-full">
            Total: {{ $total }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

        <!-- Doughnut Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 ring-1 ring-orange-100/70 shadow-sm">
            <h3 class="font-semibold text-stone-800 mb-4">Record Distribution</h3>
            <div class="relative h-64">
                <canvas id="statsChart"></canvas>
            </div>
        </div>

        <!-- Table -->
        <div class="lg:col-span-3 bg-white rounded-2xl ring-1 ring-orange-100/70 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-orange-50/60 text-stone-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold">Category</th>
                        <th class="px-6 py-4 text-right font-semibold">Count</th>
                        <th class="px-6 py-4 text-left font-semibold w-1/3">Share</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-50">
                    @foreach ($stats as $stat)
                        @php $percent = $total > 0 ? round(($stat['value'] / $total) * 100) : 0; @endphp
                        <tr class="hover:bg-orange-50/40 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-3 h-3 rounded-full" style="background: {{ $stat['color'] }}"></span>
                                    <span class="font-medium text-stone-800">{{ $stat['label'] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-stone-900">{{ $stat['value'] }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex-1 h-2 rounded-full bg-orange-50 overflow-hidden">
                                        <div class="h-full rounded-full" style="width: {{ $percent }}%; background: {{ $stat['color'] }}"></div>
                                    </div>
                                    <span class="text-xs text-stone-500 w-10 text-right">{{ $percent }}%</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('statsChart'), {
        type: 'doughnut',
        data: {
            labels: @json(collect($stats)->pluck('label')),
            datasets: [{
                data: @json(collect($stats)->pluck('value')),
                backgroundColor: @json(collect($stats)->pluck('color')),
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            cutout: '68%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 16, color: '#57534e' } }
            }
        }
    });
</script>


            <!-- Management Modules -->
            <div>
                <div class="mb-5">
                    <h2 class="font-[Playfair_Display] text-xl font-bold text-stone-900">Management Overview</h2>
                    <p class="text-xs text-stone-400 mt-1">Access your administrative modules quickly.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                    <!-- Students -->
                    <a href="{{ route('students.index') }}"
                       class="group relative overflow-hidden bg-white rounded-2xl p-6 ring-1 ring-orange-100/70 shadow-sm hover:shadow-xl hover:shadow-orange-100 hover:-translate-y-0.5 transition duration-300">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-2xl ring-1 ring-orange-100">♙</div>
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-stone-300 group-hover:bg-orange-50 group-hover:text-orange-500 transition">↗</span>
                        </div>
                        <h3 class="font-bold text-stone-900 mt-6">Student Management</h3>
                        <p class="text-sm text-stone-500 mt-2 leading-relaxed">Manage student admission, profiles and personal information.</p>
                    </a>

                    <!-- Courses -->
                    <a href="{{ route('courses.index') }}"
                       class="group relative overflow-hidden bg-white rounded-2xl p-6 ring-1 ring-orange-100/70 shadow-sm hover:shadow-xl hover:shadow-orange-100 hover:-translate-y-0.5 transition duration-300">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl ring-1 ring-amber-100">▤</div>
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-stone-300 group-hover:bg-orange-50 group-hover:text-orange-500 transition">↗</span>
                        </div>
                        <h3 class="font-bold text-stone-900 mt-6">Course Management</h3>
                        <p class="text-sm text-stone-500 mt-2 leading-relaxed">Create, update and manage academic courses.</p>
                    </a>

                    <!-- Semesters -->
                    <a href="{{ route('semesters.index') }}"
                       class="group relative overflow-hidden bg-white rounded-2xl p-6 ring-1 ring-orange-100/70 shadow-sm hover:shadow-xl hover:shadow-orange-100 hover:-translate-y-0.5 transition duration-300">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center text-2xl ring-1 ring-rose-100">▣</div>
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-stone-300 group-hover:bg-orange-50 group-hover:text-orange-500 transition">↗</span>
                        </div>
                        <h3 class="font-bold text-stone-900 mt-6">Semester Management</h3>
                        <p class="text-sm text-stone-500 mt-2 leading-relaxed">Organize academic semesters and registration periods.</p>
                    </a>

                    <!-- Enrollment -->
                    <a href="{{ route('students.index') }}"
                       class="group relative overflow-hidden bg-white rounded-2xl p-6 ring-1 ring-orange-100/70 shadow-sm hover:shadow-xl hover:shadow-orange-100 hover:-translate-y-0.5 transition duration-300">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-stone-100 text-stone-600 flex items-center justify-center text-2xl ring-1 ring-stone-200">⇄</div>
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-stone-300 group-hover:bg-orange-50 group-hover:text-orange-500 transition">↗</span>
                        </div>
                        <h3 class="font-bold text-stone-900 mt-6">Enrollment Management</h3>
                        <p class="text-sm text-stone-500 mt-2 leading-relaxed">Manage semester and course enrollment records.</p>
                    </a>

                    <!-- Attendance -->
                    <a href="{{ route('attendances.create') }}"
                       class="group relative overflow-hidden bg-white rounded-2xl p-6 ring-1 ring-orange-100/70 shadow-sm hover:shadow-xl hover:shadow-orange-100 hover:-translate-y-0.5 transition duration-300">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-lime-50 text-lime-700 flex items-center justify-center text-2xl ring-1 ring-lime-100">✓</div>
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-stone-300 group-hover:bg-orange-50 group-hover:text-orange-500 transition">↗</span>
                        </div>
                        <h3 class="font-bold text-stone-900 mt-6">Attendance Management</h3>
                        <p class="text-sm text-stone-500 mt-2 leading-relaxed">Record daily attendance and monitor student attendance.</p>
                    </a>

                    <!-- Results -->
                    <a href="{{ route('results.create') }}"
                       class="group relative overflow-hidden bg-white rounded-2xl p-6 ring-1 ring-orange-100/70 shadow-sm hover:shadow-xl hover:shadow-orange-100 hover:-translate-y-0.5 transition duration-300">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-500 flex items-center justify-center text-2xl ring-1 ring-violet-100">▥</div>
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-stone-300 group-hover:bg-orange-50 group-hover:text-orange-500 transition">↗</span>
                        </div>
                        <h3 class="font-bold text-stone-900 mt-6">Result Management</h3>
                        <p class="text-sm text-stone-500 mt-2 leading-relaxed">Manage student marks and academic results.</p>
                    </a>

                    <!-- Fees -->
                    <a href="{{ route('fees.create') }}"
                       class="group relative overflow-hidden bg-white rounded-2xl p-6 ring-1 ring-orange-100/70 shadow-sm hover:shadow-xl hover:shadow-orange-100 hover:-translate-y-0.5 transition duration-300">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-700 flex items-center justify-center text-2xl ring-1 ring-orange-100">৳</div>
                            <span class="w-8 h-8 rounded-full flex items-center justify-center text-stone-300 group-hover:bg-orange-50 group-hover:text-orange-500 transition">↗</span>
                        </div>
                        <h3 class="font-bold text-stone-900 mt-6">Fee Management</h3>
                        <p class="text-sm text-stone-500 mt-2 leading-relaxed">Track student payments and outstanding fees.</p>
                    </a>

                </div>
            </div>


            <!-- Bottom Information -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                <div class="bg-white rounded-2xl p-7 ring-1 ring-orange-100/70 shadow-sm">
                    <h3 class="font-[Playfair_Display] text-lg font-bold text-stone-900">Academic Administration</h3>
                    <p class="text-sm text-stone-500 leading-relaxed mt-3">
                        Keep your institution organized by managing student records,
                        courses, semesters, attendance, results and fee information
                        from a centralized dashboard.
                    </p>
                    <div class="mt-5 pt-4 border-t border-orange-50 flex items-center justify-between">
                        <span class="text-xs text-stone-400">Student Management System</span>
                        <span class="text-xs font-semibold text-orange-600">Admin Panel</span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-2xl p-7 bg-gradient-to-br from-orange-100 via-amber-50 to-orange-100/70 ring-1 ring-orange-100">
                    <div class="pointer-events-none absolute -right-10 -bottom-10 w-40 h-40 rounded-full bg-orange-200/50 blur-2xl"></div>
                    <div class="relative">
                        <p class="text-xs font-semibold text-orange-700 uppercase tracking-[0.2em]">Administration Note</p>
                        <h3 class="font-[Playfair_Display] text-xl font-bold text-stone-900 mt-3">Everything in one place.</h3>
                        <p class="text-sm text-stone-600 mt-2 leading-relaxed">
                            Your central workspace for maintaining academic records
                            and monitoring institutional activities.
                        </p>
                        <div class="mt-5 text-3xl text-orange-400">✦</div>
                    </div>
                </div>

            </div>

        </section>
    </main>
</div>

</body>
</html>