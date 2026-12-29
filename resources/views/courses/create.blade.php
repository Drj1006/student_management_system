<h1>Add Course</h1>

@foreach ($errors->all() as $error)
    <p style="color:red">{{ $error }}</p>
@endforeach

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <p>Course Code: <input type="text" name="course_code" value="{{ old('course_code') }}"></p>
    <p>Course Name: <input type="text" name="course_name" value="{{ old('course_name') }}"></p>
    <p>Department: <input type="text" name="department" value="{{ old('department') }}"></p>
    <p>Credit: <input type="number" step="0.5" name="credit" value="{{ old('credit') }}"></p>

    <button type="submit">Save</button>
</form>

<a href="{{ route('courses.index') }}">Back</a>