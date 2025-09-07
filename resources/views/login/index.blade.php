<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Child Information</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f6fa;
            color: #333;
            margin: 0;
            padding: 30px;
        }

        .container {
            background-color: #ffffff;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        h1, h2 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        p {
            margin: 8px 0;
            font-size: 16px;
        }

        .success-message {
            color: green;
            font-weight: bold;
            margin-bottom: 20px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background-color: #3498db;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        a:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login Page</h1>

        @if(session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif

        <h2>Child Information:</h2>
        <p><strong>Name:</strong> {{ $child->child_name }} {{ $child->child_surname }}</p>
        <p><strong>Email:</strong> {{ $child->child_email }}</p>
        <p><strong>Educational Level:</strong> {{ $child->Educational_level }}</p>
        <p><strong>Registration Number:</strong> {{ $child->registration_number }}</p>
        <p><strong>Password:</strong> {{ $child->password }}</p>
        <p><strong>Registration Date:</strong> {{ $child->date_registration }}</p>
        <p><strong>Group:</strong> {{ $child->Group }}</p>

        <h2>Parent Information:</h2>
        <p><strong>Name:</strong> {{ $child->parents_name }} {{ $child->parents_surname }}</p>
        <p><strong>Parent Phone:</strong> {{ $child->parents_phone }}</p>

        <a href="{{ route('loginchild.create') }}">Back</a>
        <a href="{{ route('loginchild.edit',$child->id) }}" style="background-color:red">Update Password</a>
        <a href="{{ route('filterNotesChild') }}" style="background-color:green">Notes</a>
    </div>
</body>
</html>
