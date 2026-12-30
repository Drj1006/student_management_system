<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fee Entry</title>
</head>
<body>
    <h1>Fee Entry</h1>
    <a href="{{ route('students.index') }}">Back to Students</a>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="GET" action="{{ route('fees.create') }}">
        <p>
            <label>Student</label>
            <select name="student_id" required>
                <option value="">Select Student</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @selected(request('student_id') == $student->id)>
                        {{ $student->student_code }} - {{ $student->first_name }} {{ $student->last_name }}
                    </option>
                @endforeach
            </select>
        </p>
        <p>
            <label>Semester</label>
            <select name="semester_id" required>
                <option value="">Select Semester</option>
                @foreach ($semesters as $semester)
                    <option value="{{ $semester->id }}" @selected(request('semester_id') == $semester->id)>
                        {{ $semester->semester_name }}
                    </option>
                @endforeach
            </select>
        </p>
        <button type="submit">Load</button>
    </form>

    @if (request('student_id') && request('semester_id'))
        <hr>
        <p>Current Status: {{ $fee->status ?? 'No record' }}</p>
        <p>Current Due: {{ $fee->due_amount ?? '-' }}</p>

        <form method="POST" action="{{ route('fees.store') }}">
            @csrf
            <input type="hidden" name="student_id" value="{{ request('student_id') }}">
            <input type="hidden" name="semester_id" value="{{ request('semester_id') }}">

            <p>
                <label>Total Fee Amount</label>
                <input type="number" step="0.01" min="1" name="amount" value="{{ old('amount', $fee->amount ?? '') }}" required>
            </p>
            <p>
                <label>Total Paid Amount</label>
                <input type="number" step="0.01" min="0" name="paid_amount" value="{{ old('paid_amount', $fee->paid_amount ?? 0) }}" required>
            </p>
            <p>
                <label>Last Payment Date</label>
                <input type="date" name="payment_date" value="{{ old('payment_date', $fee->payment_date ?? '') }}">
            </p>
            <button type="submit">Save Fee</button>
        </form>
    @endif
</body>
</html>