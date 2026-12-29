<h1>Edit Course</h1>

@foreach ($errors->all() as $error)
    <p style="color:red">{{ $error }}</p>
@endforeach

<form action="{{ route('courses.update', $course) }}" method="POST">
    @csrf
    @method('PUT')

    <p>Course Code: <input type="text" name="course_code" value="{{ old('course_code', $course->course_code) }}"></p>
    <p>Course Name: <input type="text" name="course_name" value="{{ old('course_name', $course->course_name) }}"></p>
    <p>Department: <input type="text" name="department" value="{{ old('department', $course->department) }}"></p>
    <p>Credit: <input type="number" name="credit" value="{{ old('credit', $course->credit) }}"></p>

    <button type="submit">Update</button>
</form>

<a href="{{ route('courses.index') }}">Back</a>