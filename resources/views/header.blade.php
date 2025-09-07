<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navigation</title>

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    #header {
      background-color: #ffffff;
      box-shadow: 0 8px 8px rgb(95, 3, 4);
      transition: box-shadow 0.3s ease-in-out;
      position: sticky;
      top: 0;
      z-index: 800;
    }

    .navbar1_container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1800px;
      margin: auto;
      padding: 10px 20px;
    }

    .navbar1_logo {
      width: 100px;
    }

    .navbar1_menu {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
    }

    .navbar1_menu-links {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-right: 20px;
    }

    .navbar_dropdown-link {
      color: #333;
      font-weight: 500;
      padding: 10px 15px;
      text-decoration: none;
      transition: color 0.3s, border-bottom 0.3s;
      display: inline-block;
    }

    .navbar_dropdown-link:hover {
      border-bottom: 2px solid #f59e0b;
      color: #f59e0b;
    }

    .button.is-small.w-button {
      background-color: rgb(182, 18, 21);
      color: white;
      font-weight: bold;
      padding: 14px 22px;
      text-decoration: none;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }

    .button.is-small.w-button:hover {
      background-color: #3730a3;
    }

    #buttonmenu {
      color: black;
      font-weight: bold;
      padding: 4px 20px;
      border: none;
      box-shadow: 0 4px 8px rgba(54, 140, 182, 0.97);
      border-bottom: 3px solid rgb(56, 51, 52);
      transition: background-color 0.3s ease, transform 0.2s;
      border-radius: 6px;
      background: none;
    }

    #buttonmenu:hover {
      background-color: rgb(20, 238, 20);
      transform: translateY(-2px);
    }

    /* زر الموبايل */
    .navbar1_menu-button {
      display: none;
      background: none;
      border: none;
      font-size: 28px;
      cursor: pointer;
      color: #333;
    }

    /* ميديا كويري */
    @media screen and (max-width: 768px) {
      .navbar1_menu {
        display: none;
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        background: #fff;
        padding: 10px 20px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        margin-top: 300px;
      }

      .navbar1_menu.active {
        display: flex;
      }

      .navbar1_menu-links {
        flex-direction: column;
        width: 100%;
      }

      .navbar1_menu-links a {
        padding: 12px;
        width: 100%;
        border-bottom: 1px solid #eee;
      }

      .navbar1_menu-buttons {
        margin-top: 10px;
        width: 100%;
      }

      .navbar1_menu-buttons a {
        display: block;
        text-align: center;
        width: 100%;
      }

      .navbar1_menu-button {
        display: block;
      }
    }
  </style>
</head>
<body>

<div class="navbar1_component" role="banner" id="header">
  <div class="navbar1_container">
    <a href="/" class="navbar1_logo-link">
      <img src="{{ Storage::url('photos/logo.PNG') }}" alt="Logo" class="navbar1_logo">
    </a>

    <!-- زر الموبايل -->
    <button class="navbar1_menu-button" onclick="toggleMenu()">☰</button>

    <nav role="navigation" class="navbar1_menu" id="navMenu">
      <div class="navbar1_menu-links">
        <a href="{{ route('home.index') }}" class="navbar_dropdown-link" id="buttonmenu">Accueil</a>
        <a href="{{ route('home.create') }}" class="navbar_dropdown-link" id="buttonmenu">À propos</a>
        <a href="{{ route('Activite') }}" class="navbar_dropdown-link" id="buttonmenu">Arts et Activités</a>
        <a href="{{ route('StudentLife') }}" class="navbar_dropdown-link" id="buttonmenu">Vie Étudiante</a>
        <a href="{{ route('contact.create') }}" class="navbar_dropdown-link" id="buttonmenu">Contactez-nous</a>
        <a href="{{ route('loginchild.create') }}" class="navbar_dropdown-link" id="buttonmenu">Connexion</a>
      </div>
      <div class="navbar1_menu-buttons">
        <a href="{{ route('registration.create') }}" class="button is-small w-button">S'inscrire →</a>
      </div>
    </nav>
  </div>
</div>

<script>
  function toggleMenu() {
    document.getElementById("navMenu").classList.toggle("active");
  }
</script>

</body>
</html>
