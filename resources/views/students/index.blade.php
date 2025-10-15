<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>
    <h2>Students</h2>
    <a href="/create">Add Student</a>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th>
        </tr>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>
                <a href="/edit/{{ $student->id }}">Edit</a>
                <a href="/delete/{{ $student->id }}">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
