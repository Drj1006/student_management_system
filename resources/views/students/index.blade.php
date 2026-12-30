<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students | Student Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB] font-sans text-slate-800 antialiased">

    <div class="mx-auto max-w-7xl px-5 py-10 sm:px-8 lg:px-10">

        {{-- Header --}}
        <header class="mb-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

            <div>
                <div class="mb-3 flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">
                        Academic Management
                    </p>
                </div>

                <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                    Students
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Manage and organize your student records.
                </p>
            </div>

            <a href="{{ route('students.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-5 py-3 text-sm font-medium text-white shadow-sm transition-all duration-200 hover:bg-red-600 hover:shadow-md">

                <span class="text-lg font-light">+</span>
                Add New Student

            </a>

        </header>


        {{-- Overview --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Total Students
                    </p>

                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.6"
                             stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 19.128a9.38 9.38 0 0 0 2.625.372
                                  9.337 9.337 0 0 0 4.125-.954
                                  4.125 4.125 0 0 0-7.533-2.493
                                  M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07
                                  M15 19.128v.106A12.318 12.318 0 0 1 8.624
                                  21c-2.331 0-4.512-.645-6.374-1.766
                                  v-.109a6.375 6.375 0 0 1 11.964-3.07
                                  M12 6.375a3.375 3.375 0 1 1-6.75 0
                                  3.375 3.375 0 0 1 6.75 0
                                  Z"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
                    {{ $students->count() }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Registered student records
                </p>

            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">
                        Record Status
                    </p>

                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                        Active
                    </span>
                </div>

                <p class="mt-3 text-xl font-semibold tracking-tight text-slate-900">
                    Student Directory
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    All registered students in one place.
                </p>

            </div>

        </div>


        {{-- Student Table --}}
        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-sm">

            {{-- Table Header --}}
            <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-base font-semibold text-slate-900">
                        Student Directory
                    </h2>

                    <p class="mt-1 text-xs text-slate-400">
                        View and manage student information
                    </p>
                </div>

                <span class="text-xs font-medium text-slate-400">
                    {{ $students->count() }} Records
                </span>

            </div>


            {{-- Table --}}
            <div class="overflow-x-auto">

                <table class="w-full min-w-[850px] text-left">

                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70">

                            <th class="px-6 py-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                Student
                            </th>

                            <th class="px-6 py-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                Email Address
                            </th>

                            <th class="px-6 py-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                Phone Number
                            </th>

                            <th class="px-6 py-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                Department
                            </th>

                            <th class="px-6 py-4 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                Actions
                            </th>

                        </tr>
                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse ($students as $student)

                            <tr class="transition-colors duration-150 hover:bg-slate-50/70">

                                {{-- Student Name --}}
                                <td class="whitespace-nowrap px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-600 ring-1 ring-slate-200">

                                            {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}

                                        </div>

                                        <div>
                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ $student->first_name }} {{ $student->last_name }}
                                            </p>

                                            <p class="mt-0.5 text-xs text-slate-400">
                                                Student
                                            </p>
                                        </div>

                                    </div>

                                </td>


                                {{-- Email --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                    {{ $student->email }}
                                </td>


                                {{-- Phone --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                    {{ $student->phone }}
                                </td>


                                {{-- Department --}}
                                <td class="whitespace-nowrap px-6 py-4">

                                    <span class="inline-flex rounded-md bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                                        {{ $student->department }}
                                    </span>

                                </td>


                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-6 py-4">

                                    <div class="flex items-center justify-end gap-1">

                                        <a href="{{ route('students.show', $student) }}"
                                           class="rounded-md px-3 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                            View
                                        </a>

                                        <a href="{{ route('students.edit', $student) }}"
                                           class="rounded-md px-3 py-2 text-xs font-semibold text-amber-600 transition hover:bg-amber-50">
                                            Edit
                                        </a>

                                        <form action="{{ route('students.destroy', $student) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-md px-3 py-2 text-xs font-semibold text-red-500 transition hover:bg-red-50">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">

                                    <div class="mx-auto flex max-w-sm flex-col items-center">

                                        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 fill="none" viewBox="0 0 24 24"
                                                 stroke-width="1.5" stroke="currentColor"
                                                 class="h-7 w-7">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M15 19.128a9.38 9.38 0 0 0 2.625.372
                                                      9.337 9.337 0 0 0 4.125-.954
                                                      4.125 4.125 0 0 0-7.533-2.493
                                                      M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07
                                                      M15 19.128v.106A12.318 12.318 0 0 1 8.624
                                                      21c-2.331 0-4.512-.645-6.374-1.766
                                                      v-.109a6.375 6.375 0 0 1 11.964-3.07
                                                      M12 6.375a3.375 3.375 0 1 1-6.75 0
                                                      3.375 3.375 0 0 1 6.75 0Z"/>
                                            </svg>

                                        </div>

                                        <h3 class="text-base font-semibold text-slate-800">
                                            No students found
                                        </h3>

                                        <p class="mt-2 text-sm text-slate-400">
                                            There are no student records available yet.
                                        </p>

                                        <a href="{{ route('students.create') }}"
                                           class="mt-5 text-sm font-semibold text-red-600 transition hover:text-red-700">
                                            + Add your first student
                                        </a>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

       

</body>
</html>