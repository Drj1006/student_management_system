<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        <p>First name: <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}"></p>
        <p>Last name: <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}"></p>
        <p>Gender:
            <select name="gender">
                <option value="">Select</option>
                <option value="Male" @selected(old('gender', $student->gender) == 'Male')>Male</option>
                <option value="Female" @selected(old('gender', $student->gender) == 'Female')>Female</option>
                <option value="Other" @selected(old('gender', $student->gender) == 'Other')>Other</option>
            </select>
        </p>
        <p>Phone: <input type="text" name="phone" value="{{ old('phone', $student->phone) }}"></p>
        <p>Email: <input type="email" name="email" value="{{ old('email', $student->email) }}"></p>
        <p>Address: <input type="text" name="address" value="{{ old('address', $student->address) }}"></p>
        <p>Department: <input type="text" name="department" value="{{ old('department', $student->department) }}"></p>
        <p>Admission date: <input type="date" name="admission_date" value="{{ old('admission_date', $student->admission_date) }}"></p>
        <button type="submit">Update</button>
    </form>
    <a href="{{ route('students.index') }}">Back</a>
</body>
</html>
