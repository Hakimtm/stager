<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f0f4f8;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 20px;
        }

        .profile-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 100%;
        }

        .profile-card .profile-info {
            margin-left: 20px;
        }

        .profile-card img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-card td {
            font-size: 18px;
            color: #34495e;
            padding: 10px 0;
        }

        .profile-card td strong {
            font-weight: bold;
            color: #2c3e50;
        }

        header {
            background-color: rgb(3, 38, 73);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            border-radius: 50px;
        }

        .main-nav {
            display: flex;
            gap: 30px;
        }

        .main-nav li {
            list-style: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .main-nav li:hover {
            color: #ffcc00;
            border-bottom: solid 3px #ffcc00;
        }

        .menu-icon {
            cursor: pointer;
            font-size: 20px;
            background-color: #444;
            padding: 8px 14px;
            border-radius: 5px;
            user-select: none;
        }

        .extra-menu {
            position: relative;
        }

        .dropdown {
            position: absolute;
            top: 50px;
            right: 0;
            background-color: #222;
            border-radius: 5px;
            padding: 10px 0;
            min-width: 160px;
            display: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        #menuToggle:checked + label + .dropdown {
            display: block;
        }

        .dropdown a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .dropdown a:hover {
            background-color: #444;
        }

        @media (max-width: 768px) {
            .main-nav {
                display: none;
            }
        }
        a{
          color: white;
          text-decoration: none;
        }
        .button{
          color:black,;
          background-color: red;
          padding: 10px;
        }
    </style>
</head>
<body>

    <!--Header-->
    <header>
        <div>
            <img src="{{ Storage::url('photos/'.$teacher->imager) }}" class="logo" alt="imager" width="100px">
            <h3>{{ $teacher->first_name }} {{ $teacher->last_name }}</h3>
        </div>

        <ul class="main-nav">
            <li><a href="{{ route('home.index') }}">Home</a></li>
            <li><a href="{{ route('notes.index') }}">Notes</a></li>
            <li><a href="#">--------------</a></li>
            <li><a href="#">------------------</a></li>
            <li><a href="#">------------------</a></li>
        </ul>

        <div class="extra-menu">
            <input type="checkbox" id="menuToggle">
            <label for="menuToggle" class="menu-icon">☰ Menu</label>
            <div class="dropdown">
                <a href="#">Timetables</a>
                <a href="#">Niveau</a>
                <a href="{{ route('loginchild.create') }}">Logout</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
     <br/>
    <div class="container">
        <div class="profile-card">
            <div style="display: flex; align-items: center;">
                <!-- Teacher Image -->
                <img src="{{ Storage::url('photos/'.$teacher->imager) }}" alt="Teacher Image">

                <!-- Teacher Info -->
                <div class="profile-info">
                    <table>
                        <tr>
                            <td><strong>Name:</strong> {{ $teacher->first_name }} {{ $teacher->last_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong> {{ $teacher->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Code:</strong> {{ $teacher->password }}</td>
                        </tr>
                        <tr>
                            <td><strong>Phone:</strong> {{ $teacher->phone_number }}</td>
                        </tr>
                        <tr>
                            <td><strong>Subjects:</strong> {{ $teacher->subject }}</td>
                        </tr>
                        <tr>
                            <td><strong>Address:</strong> {{ $teacher->address }}</td>
                        </tr>
                        <tr>
                            <td><strong>Hire_date:</strong> {{ $teacher->hire_date }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong> {{ $teacher->status }}</td>
                        </tr>
                        <tr>
                          <td><a href="{{ route('teachers.edit',$teacher->id) }}" class="button" >Update Information</a></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
