<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
</head>
<body>
    <h2>Add Student</h2>
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <p>First name: <input type="text" name="first_name" value="{{ old('first_name') }}"></p>
        <p>Last name: <input type="text" name="last_name" value="{{ old('last_name') }}"></p>
        <p>Gender:
            <select name="gender">
                <option value="">Select</option>
                <option value="Male" @selected(old('gender') == 'Male')>Male</option>
                <option value="Female" @selected(old('gender') == 'Female')>Female</option>
                <option value="Other" @selected(old('gender') == 'Other')>Other</option>
            </select>
        </p>
        <p>Phone: <input type="text" name="phone" value="{{ old('phone') }}"></p>
        <p>Email: <input type="email" name="email" value="{{ old('email') }}"></p>
        <p>Address: <input type="text" name="address" value="{{ old('address') }}"></p>
        <p>Department: <input type="text" name="department" value="{{ old('department') }}"></p>
        <p>Admission date: <input type="date" name="admission_date" value="{{ old('admission_date') }}"></p>
        <button type="submit">Save</button>
    </form>
    <a href="{{ route('students.index') }}">Back</a>
</body>
</html>
