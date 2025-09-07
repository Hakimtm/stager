<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f6fa;
            padding: 20px;
        }

        .form-container {
            background: white;
            padding: 25px;
            max-width: 400px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            margin-bottom: 15px;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            font-size: 16px;
        }

        button {
            padding: 10px 15px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Password</h2>

        <form action="{{ route('loginchild.update', $edits->id) }}" method="POST">
            @csrf
            @method('PUT')

            <table>
                <tr>
                    <th>Name</th>
                    <td>
                        <input type="text" value="{{ $edits->child_name }} {{ $edits->child_surname }}" disabled>
                    </td>
                <tr>
                     <th>Educational_level</th>
                    <td>
                        <input type="text"  value="{{ $edits->Educational_level }}" disabled>
                    </td>
                </tr>
                <tr>
                    <th>Group</th>
                    <td>
                        <input type="text"  value="{{ $edits->Group }}" disabled>
                    </td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>
                        <input type="text" name="email" value="{{ $edits->child_email }}" >
                    </td>
                </tr>
                <tr>
                    <th>Password</th>
                    <td>
                        <input type="text" name="password" value="{{ $edits->password }}">
                    </td>
                </tr>
                </tr>
            </table>

            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
