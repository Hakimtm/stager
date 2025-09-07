<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">

  <title>Menu Admin</title>
  <style>
    body {
      margin: 0;
      padding-top: 120px;
      font-family: 'Arial', sans-serif;
    }

    #header {
      background-color: #ffffff;
      box-shadow: 0 10px 12px rgba(16, 1, 1, 0.94);
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
    }

    .navbar1_container {
      /* display: flex; */
      padding: 10px 10px;
      /* max-width: 1800px; */
      /* margin: auto; */
      /* flex-wrap: wrap; */
    }

    .navbar1_logo {
      width: 100px;
      /* float: left; */
    }

    .navbar1_menu {
      display: flex;
      gap:20px;
      /* flex-wrap: wrap; */
      /* align-items: center; */
      float: right;
      margin-top: 30px;
    }

    #text {
      color: black;
      font-weight: bold;
      padding: 10px 20px;
      border: none;
      box-shadow: 0 4px 8px rgba(54, 140, 182, 0.97);
      border-bottom: 3px solid rgb(56, 51, 52);
      transition: background-color 0.3s ease, transform 0.2s;
      border-radius: 6px;
      text-decoration: none;
      display: inline-block;
    }

    a:hover {
      border-bottom: 2px solid orange;
      color: orange;
    }

    #text:hover {
      background-color: rgb(20, 238, 20);
      transform: translateY(-2px);
    }

    /* Extra menu for small screens */
    .extra-menu {
      display: none;
      flex-direction: column;
      align-items: flex-end;
    }

    .menu-icon {
      font-size: 20px;
      cursor: pointer;
      padding: 10px 15px;
      background: #333;
      color: white;
      border-radius: 6px;
      margin-top: 10px;
    }

    #menuToggle {
      display: none;
    }



    .dropdown {
      display: none;
      flex-direction: column;
      background: #f1f1f1;
      padding: 10px;
      margin-top: 10px;
      border-radius: 6px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      width: 250px;
      position:absolute;
    }

    .dropdown a {
      text-decoration: none;
      color: #333;
      padding: 10px 15px;
      border-bottom: 1px solid #ccc;
    }

    .dropdown a:hover {
      background-color: #ddd;
      color: green;
    }

    #menuToggle:checked + .menu-icon + .dropdown {
      display: flex;
    }

    /* Responsive */
    /* Responsive */
@media (max-width: 768px) {
  .navbar1_menu {
    display: none;
  }
}

/* always show extra-menu */
.extra-menu {
  display: flex;
}

  </style>
</head>
<body>

<div id="header">
  <div class="navbar1_container">
    <a href="/" class="navbar1_logo-link">
      <img src="{{ Storage::url('photos/logo.PNG') }}" alt="Logo" class="navbar1_logo">
    </a>

    <nav class="navbar1_menu">
      <a href="{{ route('admin.index') }}" id="text">Accueil</a>
      <a href="{{route('affichageListRegistred')}}" id="text">Liste des Inscrits</a>
      <a href="{{ route('showWaitingList') }}" id="text">Liste d'Admission Provisoire</a>
      <a href="{{route('listfinal.index')}}" id="text">Liste Finale</a>
      <a href="{{ route('payement.index') }}" id="text">Historique des Paiements</a>
    
    <!-- Menu pour mobile -->
    <div class="extra-menu">
      <input type="checkbox" id="menuToggle" >
      <label for="menuToggle" class="menu-icon">☰ Menu</label>
      <div class="dropdown">
        <a href="{{route('CountunPaid')}}">Payments Management</a>
        <a href="{{route('payement.index')}}">Historique des paiements</a>
        <a href="{{ route('teachers.create') }}">Créer un Enseignant</a>
        <a href="{{route('teachers.index')}}">Enseignants</a>
        <a href="{{ route('contact.index') }}">Réclamations et Messages</a>
        <a href="{{ route('absences.index') }}">Absences</a>
        <a href="{{ route('absencehistorique.index') }}">Historique Absences</a>
        <a href="{{ route('subjects.index') }}">Matières</a>
        <a href="{{ route('groups.index') }}">Groupe</a>
        <a href="{{ route('home.index') }}">Se Déconnecter</a>
      </div>
    </div>
    </nav>
  </div>
</div>

</body>
</html>
