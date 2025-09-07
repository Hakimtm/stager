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
  background-color:rgb(255, 0, 0);
  padding: 5px 10px;
  color: white;
  font-size: 13px;
  border-radius: 5px;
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

        #tabledds{
          th{
            background-color:  #0056b3;
            color: white;
          }
        }
        
        #search{
          font-weight: bold;
          background-color: green;
          color: white;
          padding: 10px 10px;
          width: 150px;
          font-size: 15px;
        }

        #search:hover{
          background-color: red;
          color: black;
          font-weight: bold;
        }

        #container{
      background-color: #fdfdfd;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 0 5px 5px rgb(12, 12, 12);
      margin-bottom: 40px;
      }
  </style>
</head>
<body>

@include('headeradmin')  
   
    <!--Container------------------------------------------------------------------------------------------------------>
    


    <div class="container mt-5" id="container" >
        <h2 class="text-center mb-4">Liste des Groupes</h2>
        <form action="{{route('recherch.group')}}" method="get" style="text-align: center;">
        @csrf
        <input type="text" style="width:350px;border:3px solid black" placeholder="Rechercher par Niveau scolaire" name="level" style="height:30px;">
        <input type="text" style="width:350px;border:3px solid black" placeholder="Rechercher par Groupe" name="Groupe" style="height:30px;">

        <button type="submit" id="search">Rechercher</button></form>
        </form>

        <!-- Message de succès si présent -->
        <div id="success-message" class="alert alert-success" style="display: none;">
            Groupe ajouté avec succès !
        </div>

        <!-- Bouton pour ajouter un nouveau groupe -->

        <!-- Tableau des groupes -->
        <table class="table table-bordered table-hover" id="tabledds">
            <thead>
                <tr>
                  <th>Numéro d'inscription</th>
                    <th>Nom de l'enfant</th>
                    <th>Nom de famille</th>
                    <th>Groupe</th>
                    <th>Niveau d'éducation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            @foreach($table as $child)

            <tbody>
                <!-- Exemples de données, vous pouvez les remplacer par des données dynamiques -->
                <tr>
                    <td>{{$child->registration_number}}</td>
                    <td>{{$child->name_child}}</td>
                    <td>{{$child->surname_child}}</td>
                    <td>{{$child->group}}</td>
                    <td>{{$child->Educational_level}}</td>
                    <td>
                    <!-- <a href="{{ route('groups.show', $child->id) }}" class="btn btn-warning btn-sm">Afficher</a>                        <form action="delete_group.php?id=1" method="POST" style="display:inline;"> -->
                    <a href="{{ route('groups.edit', $child->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                
                        
                <form action="{{ route('groups.destroy', $child->id) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce groupe ?')">Supprimer</button>
                </form>

                    </td>
                </tr>
               
                <!-- Ajouter d'autres lignes de groupe ici -->
            </tbody>
            @endforeach
        </table>
    </div>

    <!--Footer------------------------------------------------------------------------------------------------------>
    @include('footer')  


</body>
</html>
