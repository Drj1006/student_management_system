<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FFF9F2] font-[Inter] text-stone-700 antialiased">

    <div class="min-h-screen flex items-center justify-center p-4 md:p-8">

        <div class="w-full max-w-5xl bg-white rounded-[28px] shadow-[0_30px_80px_-20px_rgba(234,88,12,0.25)] ring-1 ring-orange-100/70 overflow-hidden grid grid-cols-1 md:grid-cols-2">

            <!-- Left Side -->
            <div class="relative bg-gradient-to-br from-orange-50 via-amber-50 to-orange-100/60 p-8 md:p-12 flex flex-col justify-between overflow-hidden">

                <!-- Decorative blobs -->
                <div class="pointer-events-none absolute -top-24 -right-24 w-64 h-64 rounded-full bg-orange-200/40 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-16 w-56 h-56 rounded-full bg-amber-200/40 blur-3xl"></div>

                <div class="relative">
                    <div class="flex items-center gap-3 mb-14">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-orange-400 to-orange-600 shadow-lg shadow-orange-200 flex items-center justify-center text-white text-xl font-bold font-[Playfair_Display]">
                            S
                        </div>
                        <div>
                            <h2 class="font-[Playfair_Display] font-bold text-lg text-stone-900 leading-tight">
                                Student Management
                            </h2>
                            <p class="text-xs tracking-wide text-stone-500">
                                Academic Management System
                            </p>
                        </div>
                    </div>

                    <div class="max-w-md">
                        <p class="text-orange-600 font-semibold text-xs mb-4 uppercase tracking-[0.25em]">
                            Welcome to SMS
                        </p>

                        <h1 class="font-[Playfair_Display] text-4xl md:text-5xl font-bold text-stone-900 leading-[1.15] mb-6">
                            Manage Your
                            <span class="italic text-orange-600">Academic</span>
                            Journey.
                        </h1>

                        <p class="text-stone-500 leading-7">
                            A simple and organized platform to manage student
                            information, courses, attendance and academic
                            performance in one place.
                        </p>
                    </div>

                    <div class="mt-10 space-y-5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white/80 backdrop-blur ring-1 ring-orange-100 shadow-sm flex items-center justify-center text-orange-600">
                                <span class="font-semibold text-sm">01</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-stone-800">Student Records</h3>
                                <p class="text-sm text-stone-500">Organize student information easily.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white/80 backdrop-blur ring-1 ring-orange-100 shadow-sm flex items-center justify-center text-orange-600">
                                <span class="font-semibold text-sm">02</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-stone-800">Attendance Tracking</h3>
                                <p class="text-sm text-stone-500">Keep track of daily attendance.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white/80 backdrop-blur ring-1 ring-orange-100 shadow-sm flex items-center justify-center text-orange-600">
                                <span class="font-semibold text-sm">03</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-stone-800">Academic Results</h3>
                                <p class="text-sm text-stone-500">Manage courses and student results.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="relative text-xs text-stone-400 mt-12">
                    © 2026 Student Management System. All rights reserved.
                </p>
            </div>

            <!-- Right Side: Login -->
            <div class="p-8 md:p-14 flex items-center justify-center">

                <div class="w-full max-w-md">

                    <div class="mb-10">
                        <p class="text-xs font-semibold text-orange-600 tracking-[0.25em] mb-3">
                            STUDENT PORTAL
                        </p>

                        <h2 class="font-[Playfair_Display] text-3xl font-bold text-stone-900 mb-3">
                            Welcome Back
                        </h2>

                        <p class="text-stone-500">
                            Please enter your details to sign in to your account.
                        </p>
                    </div>

                    @if (session('error'))
                        <div class="mb-6 rounded-xl bg-red-50 ring-1 ring-red-100 px-4 py-3 text-sm text-red-600">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl bg-red-50 ring-1 ring-red-100 px-4 py-3 text-sm text-red-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium text-stone-700 mb-2">
                                Email Address
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                                required
                                class="w-full px-4 py-3.5 rounded-xl bg-orange-50/30 border border-stone-200 placeholder-stone-400 text-stone-800 outline-none transition focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                            >
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label for="password" class="text-sm font-medium text-stone-700">
                                    Password
                                </label>
                                <a href="#" class="text-sm font-medium text-orange-600 hover:text-orange-700 transition">
                                    Forgot Password?
                                </a>
                            </div>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                                class="w-full px-4 py-3.5 rounded-xl bg-orange-50/30 border border-stone-200 placeholder-stone-400 text-stone-800 outline-none transition focus:bg-white focus:border-orange-400 focus:ring-4 focus:ring-orange-100"
                            >
                        </div>

                        <div class="flex items-center pt-1">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                class="w-4 h-4 rounded border-stone-300 accent-orange-500"
                            >
                            <label for="remember" class="ml-2 text-sm text-stone-600">
                                Remember me
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full mt-2 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold tracking-wide py-3.5 rounded-xl shadow-lg shadow-orange-200 transition duration-200 hover:-translate-y-0.5 active:translate-y-0"
                        >
                            Sign In
                        </button>
                    </form>

                    <div class="mt-8 text-center">
                        <p class="text-sm text-stone-500">
                            Don't have an account?
                            <a href="#" class="font-semibold text-orange-600 hover:text-orange-700 transition">
                                Contact Administration
                            </a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>

</body>
</html>