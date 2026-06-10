<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    <a href="{{ route('students.index') }}">Back to list</a>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
        <p>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ $student->name }}">
            @error('name') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ $student->email }}">
            @error('email') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Age:</label><br>
            <input type="number" name="age" value="{{ $student->age }}">
            @error('age') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Course:</label><br>
            <input type="text" name="course" value="{{ $student->course }}">
            @error('course') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <button type="submit">Update Student</button>
    </form>
</body>
</html>
