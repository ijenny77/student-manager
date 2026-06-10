<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>
    <h1>Student Details</h1>
    <a href="{{ route('students.index') }}">Back to list</a>

    <table border="1" cellpadding="8">
        <tr><th>ID</th><td>{{ $student->id }}</td></tr>
        <tr><th>Name</th><td>{{ $student->name }}</td></tr>
        <tr><th>Email</th><td>{{ $student->email }}</td></tr>
        <tr><th>Age</th><td>{{ $student->age }}</td></tr>
        <tr><th>Course</th><td>{{ $student->course }}</td></tr>
    </table>

    <br>
    <a href="{{ route('students.edit', $student->id) }}">Edit this student</a>
</body>
</html>
