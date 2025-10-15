<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
<form method="POST" action="/update/{{ $student->id }}">
    @csrf
    Name: <input type="text" name="name" value="{{ $student->name }}"><br><br>
    Email: <input type="email" name="email" value="{{ $student->email }}"><br><br>
    Phone: <input type="text" name="phone" value="{{ $student->phone }}"><br><br>
    <button type="submit">Update</button>
</form>
</body>
</html>
