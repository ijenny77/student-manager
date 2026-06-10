<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h1>Add New Student</h1>
    <a href="{{ route('students.index') }}">Back to list</a>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <p>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Age:</label><br>
            <input type="number" name="age" value="{{ old('age') }}">
            @error('age') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Course:</label><br>
            <input type="text" name="course" value="{{ old('course') }}">
            @error('course') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <button type="submit">Save Student</button>
    </form>
</body>
</html>
