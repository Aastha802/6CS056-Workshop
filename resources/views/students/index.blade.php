<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>


    <h1>Students</h1>


    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif


    <a href="{{ route('students.create') }}">Add New Student</a>


    <hr>


    @forelse ($students as $student)


        <p>
            Name: {{ $student->name }} <br>
            Email: {{ $student->email }} <br>
            Student ID: {{ $student->student_id }} <br>
            Course: {{ $student->course }}
        </p>


        <hr>


    @empty


        <p>No students found.</p>


    @endforelse


</body>
</html>
