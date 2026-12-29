<h1>Edit Semester</h1>

@foreach ($errors->all() as $error)
    <p style="color:red">{{ $error }}</p>
@endforeach

<form action="{{ route('semesters.update', $semester) }}" method="POST">
    @csrf
    @method('PUT')

    <p>Semester Name: <input type="text" name="semester_name" value="{{ old('semester_name', $semester->semester_name) }}"></p>
    <p>Start Date: <input type="date" name="start_date" value="{{ old('start_date', $semester->start_date->format('Y-m-d')) }}"></p>
    <p>End Date: <input type="date" name="end_date" value="{{ old('end_date', $semester->end_date->format('Y-m-d')) }}"></p>

    <button type="submit">Update</button>
</form>

<a href="{{ route('semesters.index') }}">Back</a>