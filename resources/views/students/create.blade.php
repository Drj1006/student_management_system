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

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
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

        <h3>Guardian</h3>
        <p>First name: <input type="text" name="guardian[first_name]" value="{{ old('guardian.first_name') }}"></p>
        <p>Last name: <input type="text" name="guardian[last_name]" value="{{ old('guardian.last_name') }}"></p>
        <p>Relation: <input type="text" name="guardian[relation]" value="{{ old('guardian.relation') }}"></p>
        <p>Phone: <input type="text" name="guardian[phone]" value="{{ old('guardian.phone') }}"></p>
        <p>Occupation: <input type="text" name="guardian[occupation]" value="{{ old('guardian.occupation') }}"></p>
        <p>Address: <input type="text" name="guardian[address]" value="{{ old('guardian.address') }}"></p>

        <h3>Emergency Contact</h3>
        <p>Name: <input type="text" name="contact[name]" value="{{ old('contact.name') }}"></p>
        <p>Relation: <input type="text" name="contact[relation]" value="{{ old('contact.relation') }}"></p>
        <p>Phone: <input type="text" name="contact[phone]" value="{{ old('contact.phone') }}"></p>
        <p>Address: <input type="text" name="contact[address]" value="{{ old('contact.address') }}"></p>

        <h3>Photo (max 2 MB)</h3>
        <p><input type="file" name="photo" accept="image/*"></p>

        <h3>Document (optional, max 50 MB)</h3>
        <p>Document name: <input type="text" name="document_name" value="{{ old('document_name') }}"></p>
        <p>File: <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png"></p>

        <button type="submit">Save</button>
    </form>
    <a href="{{ route('students.index') }}">Back</a>
</body>
</html>