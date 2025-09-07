<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyWebsite</title>

  <link rel="icon" href="{{ Storage::url('imager/icon.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">

  <style>

/*Container----------------------------------------------------------------------- */
/*--------------------------------------- */

        .container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
        }

        .form-table {
            margin-bottom: 20px;
        }

        .form-table label {
            font-weight: bold;
            color: #333;
        }

        .form-control {
            border-radius: 4px;
            border: 1px solid #ddd;
            padding: 10px;
            width: 100%;
            margin-top: 5px;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color:rgb(19, 122, 5);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        #success{
            background-color: green;
            text-align: center;
        }
        #input{
            border: 2px solid black;
        }
/*------------------------------------------------------- */
#container{
  background-color: #fdfdfd;
  padding: 40px 30px;
  border-radius: 15px;
  box-shadow: 0 0 5px 5px rgb(12, 12, 12);
  margin-bottom: 40px;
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
            color: white;
          }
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
<br>
    @if (session('success'))
    <div id="success">
        Paiement effectué avec succès. Merci pour votre confiance.
    </div>
@endif

    <div class="container" id="container">
        <h2>Modifier le groupe</h2>
        <form action="{{ route('groups.update', $table->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-table">
                <label for="name_child">Nom de l'enfant :</label>
                <input id="input" type="text" name="name_child" value="{{ $table->name_child }}" class="form-control" required>
            </div>

            <div class="form-table">
                <label for="surname_child">Nom de famille :</label>
                <input id="input" type="text" name="surname_child" value="{{ $table->surname_child }}" class="form-control" required>
            </div>

            <div class="form-table">
                <label for="table">Groupe :</label>
                <input id="input" type="text" name="group" value="{{ $table->group }}" class="form-control" required>
            </div>

            <div class="form-table">
                <label for="Educational_level">Niveau d'éducation :</label>
                <input id="input" type="text" name="Educational_level" value="{{ $table->Educational_level }}" class="form-control" required>
            </div>


            <button type="submit" class="btn btn-primary">Mettre à jour le groupe</button>
        </form>
    </div>

    <!-- Script Bootstrap (pour les interactions JS, modales, etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<br>
    <!--Footer------------------------------------------------------------------------------------------------------>
    @include('footer')  



</body>
</html>
