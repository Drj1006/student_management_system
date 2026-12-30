<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Student | Student Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F9FB] font-sans text-slate-800 antialiased">

    <div class="mx-auto max-w-5xl px-5 py-10 sm:px-8 lg:px-10">

        {{-- Header --}}
        <div class="mb-8">

            <a href="{{ route('students.index') }}"
               class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-red-600">

                <span class="text-lg">←</span>
                Back to Students

            </a>

            <div class="mb-3 flex items-center gap-2">
                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>

                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">
                    Student Management
                </p>
            </div>

            <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                Add New Student
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Enter the required information to register a new student.
            </p>

        </div>


        {{-- Form Card --}}
        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">

                <h2 class="text-base font-semibold text-slate-900">
                    Student Registration Form
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    Complete the sections below with accurate information.
                </p>

            </div>


            <div class="p-6 sm:p-8">

                {{-- Validation Errors --}}
                @if ($errors->any())

                    <div class="mb-8 rounded-lg border border-red-200 bg-red-50 p-4">

                        <div class="mb-2 flex items-center gap-2">
                            <span class="font-semibold text-red-700">
                                Please fix the following errors:
                            </span>
                        </div>

                        @foreach ($errors->all() as $error)
                            <p class="mt-1 text-sm text-red-600">
                                • {{ $error }}
                            </p>
                        @endforeach

                    </div>

                @endif


                <form action="{{ route('students.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf


                    {{-- Student Information --}}
                    <div class="mb-10">

                        <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-sm font-semibold text-red-600">
                                01
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Student Information
                                </h3>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Basic personal and academic details
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    First Name
                                </label>

                                <input type="text" name="first_name"
                                       placeholder="Enter first name"
                                       value="{{ old('first_name') }}"
                                       class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Last Name
                                </label>

                                <input type="text" name="last_name"
                                       placeholder="Enter last name"
                                       value="{{ old('last_name') }}"
                                       class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Gender
                                </label>

                                <select name="gender"
                                        class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-400 focus:ring-2 focus:ring-red-100">

                                    <option value="">Select Gender</option>

                                    <option value="Male" @selected(old('gender') == 'Male')>
                                        Male
                                    </option>

                                    <option value="Female" @selected(old('gender') == 'Female')>
                                        Female
                                    </option>

                                    <option value="Other" @selected(old('gender') == 'Other')>
                                        Other
                                    </option>

                                </select>
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Phone Number
                                </label>

                                <input type="text" name="phone"
                                       placeholder="Enter phone number"
                                       value="{{ old('phone') }}"
                                       class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Email Address
                                </label>

                                <input type="email" name="email"
                                       placeholder="Enter email address"
                                       value="{{ old('email') }}"
                                       class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Department
                                </label>

                                <input type="text" name="department"
                                       placeholder="Enter department"
                                       value="{{ old('department') }}"
                                       class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Address
                                </label>

                                <input type="text" name="address"
                                       placeholder="Enter address"
                                       value="{{ old('address') }}"
                                       class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Admission Date
                                </label>

                                <input type="date" name="admission_date"
                                       value="{{ old('admission_date') }}"
                                       class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>

                        </div>

                    </div>


                    {{-- Guardian Information --}}
                    <div class="mb-10">

                        <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-sm font-semibold text-red-600">
                                02
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Guardian Information
                                </h3>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Details of the student's guardian
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    First Name
                                </label>

                                <input type="text" name="guardian[first_name]"
                                       placeholder="Guardian first name"
                                       value="{{ old('guardian.first_name') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Last Name
                                </label>

                                <input type="text" name="guardian[last_name]"
                                       placeholder="Guardian last name"
                                       value="{{ old('guardian.last_name') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Relation
                                </label>

                                <input type="text" name="guardian[relation]"
                                       placeholder="Father / Mother"
                                       value="{{ old('guardian.relation') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Phone Number
                                </label>

                                <input type="text" name="guardian[phone]"
                                       placeholder="Guardian phone"
                                       value="{{ old('guardian.phone') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Occupation
                                </label>

                                <input type="text" name="guardian[occupation]"
                                       placeholder="Guardian occupation"
                                       value="{{ old('guardian.occupation') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Address
                                </label>

                                <input type="text" name="guardian[address]"
                                       placeholder="Guardian address"
                                       value="{{ old('guardian.address') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>

                        </div>

                    </div>


                    {{-- Emergency Contact --}}
                    <div class="mb-10">

                        <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-sm font-semibold text-red-600">
                                03
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Emergency Contact
                                </h3>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Contact details for emergency situations
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Contact Name
                                </label>

                                <input type="text" name="contact[name]"
                                       placeholder="Contact person name"
                                       value="{{ old('contact.name') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Relation
                                </label>

                                <input type="text" name="contact[relation]"
                                       placeholder="Enter relation"
                                       value="{{ old('contact.relation') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Phone Number
                                </label>

                                <input type="text" name="contact[phone]"
                                       placeholder="Emergency phone"
                                       value="{{ old('contact.phone') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Address
                                </label>

                                <input type="text" name="contact[address]"
                                       placeholder="Contact address"
                                       value="{{ old('contact.address') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>

                        </div>

                    </div>


                    {{-- Student Photo --}}
                    <div class="mb-10">

                        <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-sm font-semibold text-red-600">
                                04
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Student Photo
                                </h3>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Upload a recent student photograph
                                </p>
                            </div>

                        </div>


                        <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50/70 p-5">

                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Upload Photo
                            </label>

                            <input type="file" name="photo" accept="image/*"
                                   class="block w-full cursor-pointer text-sm text-slate-500 file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-white file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-slate-700 file:shadow-sm hover:file:bg-slate-100">

                            <p class="mt-2 text-xs text-slate-400">
                                Supported image formats. Maximum file size: 2 MB.
                            </p>

                        </div>

                    </div>


                    {{-- Student Document --}}
                    <div class="mb-10">

                        <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-4">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-sm font-semibold text-red-600">
                                05
                            </div>

                            <div>
                                <h3 class="text-base font-semibold text-slate-900">
                                    Student Document
                                </h3>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    Upload supporting student documents
                                </p>
                            </div>

                        </div>


                        <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Document Name
                                </label>

                                <input type="text" name="document_name"
                                       placeholder="Enter document name"
                                       value="{{ old('document_name') }}"
                                       class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-red-400 focus:ring-2 focus:ring-red-100">
                            </div>


                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Upload Document
                                    <span class="font-normal text-slate-400">(Optional)</span>
                                </label>

                                <input type="file" name="document"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       class="block w-full cursor-pointer text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-3 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">

                                <p class="mt-2 text-xs text-slate-400">
                                    PDF, JPG or PNG. Maximum 50 MB.
                                </p>
                            </div>

                        </div>

                    </div>


                    {{-- Form Actions --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                        <a href="{{ route('students.index') }}"
                           class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-6 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">

                            Cancel

                        </a>


                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-7 py-3 text-sm font-medium text-white shadow-sm transition duration-200 hover:bg-red-600 hover:shadow-md">

                            Save Student

                        </button>

                    </div>

                </form>

            </div>

        </div>


        {{-- Footer --}}
        <footer class="mt-8 text-center text-xs text-slate-400">
            Student Management System
        </footer>

    </div>

</body>
</html>
