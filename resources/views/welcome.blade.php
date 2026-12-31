<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB]">

    <div class="min-h-screen flex items-center justify-center p-4 md:p-8">

        <div class="w-full max-w-6xl bg-white rounded-3xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

            <!-- Left Side -->
            <div class="bg-[#F1F5F9] p-8 md:p-12 flex flex-col justify-between">

                <div>
                    <div class="flex items-center gap-3 mb-16">
                        <div class="w-11 h-11 bg-red-600 rounded-xl flex items-center justify-center text-white text-xl font-bold">
                            S
                        </div>

                        <div>
                            <h2 class="font-bold text-xl text-slate-800">
                                Student Management
                            </h2>
                            <p class="text-xs text-slate-500">
                                Academic Management System
                            </p>
                        </div>
                    </div>

                    <div class="max-w-md">
                        <p class="text-red-600 font-semibold text-sm mb-4 uppercase tracking-widest">
                            Welcome to SMS
                        </p>

                        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 leading-tight mb-6">
                            Manage Your
                            <span class="text-red-600">Academic</span>
                            Journey.
                        </h1>

                        <p class="text-slate-500 leading-7">
                            A simple and organized platform to manage student
                            information, courses, attendance and academic
                            performance in one place.
                        </p>
                    </div>

                    <div class="mt-10 space-y-5">

                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-red-600">
                                <span class="font-bold">01</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-800">Student Records</h3>
                                <p class="text-sm text-slate-500">Organize student information easily.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-red-600">
                                <span class="font-bold">02</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-800">Attendance Tracking</h3>
                                <p class="text-sm text-slate-500">Keep track of daily attendance.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-red-600">
                                <span class="font-bold">03</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-800">Academic Results</h3>
                                <p class="text-sm text-slate-500">Manage courses and student results.</p>
                            </div>
                        </div>

                    </div>
                </div>

                <p class="text-sm text-slate-400 mt-12">
                    © 2026 Student Management System. All rights reserved.
                </p>

            </div>


            <!-- Right Side: Login UI -->
            <div class="p-8 md:p-14 flex items-center justify-center">

                <div class="w-full max-w-md">

                    <div class="mb-10">
                        <p class="text-sm font-semibold text-red-600 mb-3">
                            STUDENT PORTAL
                        </p>

                        <h2 class="text-3xl font-bold text-slate-900 mb-3">
                            Welcome Back!
                        </h2>

                        <p class="text-slate-500">
                            Please enter your details to sign in to your account.
                        </p>
                    </div>

                    <!-- Login Form: Frontend Only -->
                    <form>

                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Email Address
                            </label>

                            <input
                                type="email"
                                placeholder="Enter your email address"
                                class="w-full px-4 py-3.5 rounded-xl border border-slate-200 outline-none focus:border-red-500 focus:ring-4 focus:ring-red-50 transition"
                            >
                        </div>

                        <div class="mb-5">
                            <div class="flex justify-between items-center mb-2">
                                <label class="text-sm font-semibold text-slate-700">
                                    Password
                                </label>

                                <a href="#" class="text-sm text-red-600 hover:text-red-700 font-medium">
                                    Forgot Password?
                                </a>
                            </div>

                            <input
                                type="password"
                                placeholder="Enter your password"
                                class="w-full px-4 py-3.5 rounded-xl border border-slate-200 outline-none focus:border-red-500 focus:ring-4 focus:ring-red-50 transition"
                            >
                        </div>

                        <div class="flex items-center mb-8">
                            <input
                                type="checkbox"
                                id="remember"
                                class="w-4 h-4 accent-red-600"
                            >

                            <label for="remember" class="ml-2 text-sm text-slate-600">
                                Remember me
                            </label>
                        </div>

                        <button
                            type="button"
                            class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3.5 rounded-xl transition shadow-lg shadow-red-100"
                        >
                            Sign In
                        </button>

                    </form>

                    <div class="mt-8 text-center">
                        <p class="text-sm text-slate-500">
                            Don't have an account?
                            <a href="#" class="text-red-600 font-semibold hover:text-red-700">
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