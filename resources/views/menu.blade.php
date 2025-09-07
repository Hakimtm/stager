<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f7f7; /* Couleur de fond neutre */
        }

        header {
            background-color: #4caf50; /* Couleur verte douce */
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .main-nav {
            display: flex;
            gap: 20px;
        }

        .main-nav li {
            list-style: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .main-nav li:hover {
            color: #ffffff; /* Blanc au survol */
            border-bottom: solid 2px #ffffff; /* Bordure blanche */
        }

        /* Hidden checkbox */
        #menuToggle {
            display: none;
        }

        .menu-icon {
            cursor: pointer;
            font-size: 24px;
            background-color: #333;
            padding: 10px 15px;
            border-radius: 5px;
            color: white;
            user-select: none;
        }

        .extra-menu {
            position: relative;
        }

        .dropdown {
            position: absolute;
            top: 50px; /* Ajuster pour la position du menu */
            right: 0;
            background-color: #333; /* Fond sombre */
            border-radius: 5px;
            padding: 10px 0;
            min-width: 160px;
            display: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            z-index: 9999;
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
            background-color: #555; /* Fond plus clair au survol */
        }
    </style>
</head>
<body>
<header>
    <div class="logo">MyWebsite</div>

    <!-- Liste principale -->
    <ul class="main-nav">
        <li><a href="{{ route('home.index') }}">Home</a></li>
        <li><a href="{{ route('home.create') }}">About</a></li>
        <li><a href="{{ route('registration.create') }}">Registration</a></li>
        <li><a href="{{ route('contact.create') }}">Contact Us</a></li>
        <li><a href="{{ route('loginchild.create') }}">Login</a></li>
    </ul>

    <!-- Menu additionnel -->
    <div class="extra-menu">
        <input type="checkbox" id="menuToggle">
        <label for="menuToggle" class="menu-icon">☰</label>
        <div class="dropdown">
            <a href="#">Settings</a>
            <a href="#">Dashboard</a>
            <a href="#">Logout</a>
            <a href="{{route('teachers.index')}}">Teachers</a>
        </div>
    </div>
</header>
</body>
</html>
