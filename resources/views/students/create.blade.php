<!DOCTYPE html>
<html>
<head>
    <title>Create Student</title>
</head>
<body>


    <h1>Create Student</h1>


    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('students.store') }}" method="POST">


        @csrf


        <label>Student Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <br><br>


        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <br><br>


        <label>Student ID:</label><br>
        <input type="text" name="student_id" value="{{ old('student_id') }}" required>
        <br><br>


        <label>Course:</label><br>
        <input type="text" name="course" value="{{ old('course') }}" required>
        <br><br>


        <button type="submit">Add Student</button>


    </form>


    <br>


    <a href="{{ route('students.index') }}">View All Students</a>


</body>
</html>
