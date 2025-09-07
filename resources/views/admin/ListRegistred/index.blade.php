<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyWebsite</title>

  <link rel="icon" href="{{ Storage::url('imager/icon.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">

  <style>
   

    h1 {
    color: #333;
    font-size: 2rem;
    margin-bottom: 20px;
}

table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      border: 1px solid #dee2e6;
      padding: 10px;
      text-align: center;
      vertical-align: middle;
      font-weight: bold;
    }

    th {
      background-color: #032649;
      color: white;
    }

    img {
      border-radius: 8px;
    }

    .btn-sm {
      font-size: 0.8rem;
    }


a.button {
    padding: 6px 12px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    margin-right: 5px;
    display: inline-block;
    transition: background-color 0.3s ease;
}

a.button:hover {
    background-color: #0056b3;
}

button {
    padding: 6px 12px;
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #c82333;
}

form {
    display: inline;
}

@media (max-width: 768px) {
    table {
        border: none;
    }
    th, td {
        display: block;
        width: 100%;
        box-sizing: border-box;
    }
    th {
        display: none;
    }
    td {
        position: relative;
        padding-left: 50%;
    }
    td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        top: 10px;
        font-weight: bold;
        color: #333;
    }
}

/*Container----------------------------------------------------------------------- */
.container {
  background-color: #fdfdfd;
  padding: 40px 30px;
  border-radius: 15px;
  box-shadow: 0 0 5px 5px rgb(12, 12, 12);
  margin-bottom: 40px;
}

.container h1 {
  font-size: 3rem;
  font-weight: bold;
  color: #032649;
  margin-bottom: 30px;
  text-align: center;
}

.container form {
  margin-bottom: 20px;
  text-align: center;
}

.container input[type="text"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 1px solid #ccc;
  width: 250px;
  margin-right: 10px;
  font-size: 16px;
}

.container button {
  background-color: #007bff;
  padding: 10px 18px;
  color: white;
  font-size: 16px;
  border-radius: 8px;
  border: none;
  transition: background-color 0.3s ease;
}

.container button:hover {
  background-color: #0056b3;
}

   

    .main-nav {
      display: flex;
      gap: 150px;
    }

    .main-nav li {
      list-style: none;
      cursor: pointer;
      transition: 0.3s;
    }

    .main-nav li:hover {
      color: #ffcc00;
      border-bottom: solid 3px   #ffcc00;
    }

    /* Hidden checkbox */
    #menuToggle {
      display: none;
    }

    .menu-icon {
      cursor: pointer;
      font-size: 20px;
      background-color: #444;
      padding: 8px 14px;
      border-radius: 5px;
      user-select: none;
      color: white;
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
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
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

    /* Show dropdown when checkbox is checked */
    #menuToggle:checked + label + .dropdown {
      display: block;
    }

    @media (max-width: 768px) {
      .main-nav {
        display: none;
      }
    }


        /* Responsive Design */
        @media (max-width: 1200px) {
            .imgul {
                gap: 15px;
            }

            .imgul li div label {
                font-size: 2rem;
            }

            .footer {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 768px) {
            .navbar ul {
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }

            .rechercher {
                width: 150px;
            }

            .imgul {
                flex-direction: column;
                gap: 20px;
            }

            .imgul li img {
                width: 80%;
            }

            .imgul li div label {
                font-size: 1.8rem;
            }

            .footer {
                font-size: 1rem;
                padding: 15px;
            }
        }

        @media (max-width: 480px) {
            .navbar ul li a {
                font-size: 14px;
            }

            .rechercher {
                width: 120px;
                font-size: 12px;
            }

            .imgul li div label {
                font-size: 1.5rem;
            }

            .imgul li div button {
                padding: 8px 16px;
                font-size: 14px;
            }

            .footer {
                font-size: 0.9rem;
                padding: 10px;
            }
        }
        .main-nav li a {
            text-decoration: none;
            color: white;
        }

        #search{
          font-weight: bold;
          background-color: green;
          color: white;
        }

        #search:hover{
          background-color: red;
          color: black;
          font-weight: bold;
        }
      
  </style>
</head>
<body>

@include('headeradmin')  
   
    <!--Container------------------------------------------------------------------------------------------------------>
    
<div class="container mt-5">
@if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Affichage du message de succès -->
    @if(session('success'))
        <div class="alert alert-success" id="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Affichage du message d'information -->
    @if(session('info'))
        <div class="alert alert-danger" id="alert-info">
            {{ session('info') }}
        </div>
    @endif

    <!-- Affichage du message d'erreur -->
    @if(session('error'))
        <div class="alert alert-danger" id="alert-danger">
            {{ session('error') }}
        </div>
    @endif  
    <h1>Liste des Enfants</h1>
    <div>
<form action="{{ route('searchBySurname') }}" method="GET">
    <input type="text" name="surname" style="width:350px;border:3px solid black" placeholder="Rechercher par nom" >
    <button type="submit" id="search">Rechercher</button>
</form>
</div>

<div>
<table class="table table-hover table-bordered table-striped shadow-sm">
    <thead class="table-dark text-white">
        <tr>
            <th scope="col">Image</th>
            <th scope="col">Nom</th>
            <th scope="col">Prénom</th>
            <th scope="col">Numéro d'inscription</th>
            <th scope="col">Groupe</th>
            <th scope="col">Date de naissance</th>
            <th scope="col">Email</th>
            <th scope="col">Téléphone</th>
            <th scope="col">Niveau d'éducation</th>
            <th scope="col">Informations du père</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($table as $child)
        <tr>
            <td><img src="{{ Storage::url('photos/' . $child->imager) }}" width="100px" ></td>
            <td>{{ $child->child_name }}</td>
            <td>{{ $child->child_surname }}</td>
            <td>{{ $child->registration_number }}</td>
            <td>{{ $child->Group }}</td>
            <td>{{ \Carbon\Carbon::parse($child->child_birthdate)->format('d-m-Y') }}</td>
            <td>{{ $child->child_email }}</td>
            <td>{{ $child->parents_phone }}</td>
            <td>{{ $child->Educational_level }}</td>
            <td >
                <a href="{{ route('parentChilds', $child->id) }}" class="btn btn-link" style="text-decoration:none;background-color:#007bff;color:white;border-readius:50px;font-weight: bold;">Informations du père</a>
            </td>
            <td>
                <form method="POST" action="{{ route('listfinal.store') }}">
                    @csrf
                    <input type="hidden" name="child_id" value="{{ $child->id }}">
                    <button class="btn btn-success btn-sm" type="submit">✅ Marquer comme payé</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>
</div>
    <!--Footer------------------------------------------------------------------------------------------------------>
    @include('footer')  

    <!-- JavaScript to fade out the alert after 5 seconds -->
    <script>
  document.addEventListener("DOMContentLoaded", function() {
    const alert = document.getElementById('success-alert');
    if (alert) {
      setTimeout(() => {
        alert.style.opacity = "0";
        setTimeout(() => alert.remove(), 1000);
      }, 5000);
    }
  });

    // Fonction pour supprimer les alertes après 5 secondes
    setTimeout(function() {
        // Cacher l'élément avec la classe alert après 5 secondes
        var alertSuccess = document.getElementById('alert-success');
        var alertError = document.getElementById('alert-error');
        var alertInfo = document.getElementById('alert-info');

        // Vérifie si les alertes existent et les cache après 5 secondes
        if (alertSuccess) {
            alertSuccess.style.display = 'none';
        }

        if (alertError) {
            alertError.style.display = 'none';
        }

        if (alertInfo) {
            alertInfo.style.display = 'none';
        }
    }, 5000); // 5000 ms = 5 secondes
</script>

</body>
</html>