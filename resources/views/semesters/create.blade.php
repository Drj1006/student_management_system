<h1>Add Semester</h1>

@foreach ($errors->all() as $error)
    <p style="color:red">{{ $error }}</p>
@endforeach

<form action="{{ route('semesters.store') }}" method="POST">
    @csrf

    <p>Semester Name: <input type="text" name="semester_name" value="{{ old('semester_name') }}" placeholder="Spring 2026"></p>
    <p>Start Date: <input type="date" name="start_date" value="{{ old('start_date') }}"></p>
    <p>End Date: <input type="date" name="end_date" value="{{ old('end_date') }}"></p>

    <button type="submit">Save</button>
</form>

<a href="{{ route('semesters.index') }}">Back</a>