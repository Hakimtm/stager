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

#container{
  background-color: #fdfdfd;
  padding: 35px 28px;
  border-radius: 15px;
  box-shadow: 0 0 5px 5px rgb(12, 12, 12);
  margin-bottom: 40px;
}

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
}

.container input[type="text"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 2px solid black;
  margin-right: 10px;
  font-size: 16px;
}
.container input[type="date"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 2px solid black;
  margin-right: 10px;
  font-size: 16px;
}
.container select {
  padding: 10px 15px;
  border-radius: 8px;
  border: 2px solid black;
  margin-right: 10px;
  font-size: 16px;
}
.container input[type="email"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 2px solid black;
  margin-right: 10px;
  font-size: 16px;
}

.container input[type="file"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 2px solid black;
  margin-right: 10px;
  font-size: 16px;
}


.container button {
  width:150px ;
  background-color: #007bff;
  padding: 10px 18px;
  color: white;
  font-size: 16px;
  border-radius: 8px;
  border: none;
  transition: background-color 0.3s ease;
}

.container button:hover {
  background-color:rgb(84, 216, 8);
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
        #btns{
            float: right;
        }
        #annuler{
            width: 150px;
            padding: 9px 20px;
            border-radius: 8px;
            background-color: red;
            font-weight: bold;
        }
  </style>
</head>
<body>

@include('headeradmin')  
   
    <!--Container------------------------------------------------------------------------------------------------------>
    <br>
    <div class="container" id="container">
        <h2 class="mb-4">Ajouter un enseignant</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="mb-3 col-md-4">
            <label>Imager</label>
            <input placeholder="Imager" type="file" name="imager" class="form-control" required>
        </div>

        <div class="mb-3 col-md-4">
            <label>Prénom</label>
            <input placeholder="Prénom" type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
        </div>

        <div class="mb-3 col-md-4">
            <label>Nom</label>
            <input placeholder="Nom" type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
        </div>
    </div>

    <div class="row">
        <div class="mb-3 col-md-4">
            <label>Email</label>
            <input placeholder="Email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3 col-md-4">
            <label>Téléphone</label>
            <input placeholder="Téléphone" type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}">
        </div>

        <div class="mb-3 col-md-4">
            <label>Adresse</label>
            <input placeholder="Adresse" type="text" name="address" class="form-control" value="{{ old('address') }}">
        </div>
    </div>

    <div class="row">
        <div class="mb-3 col-md-4">
            <label>Matière</label>
            <input placeholder="Matière" type="text" name="subject" class="form-control" value="{{ old('subject') }}" required>
        </div>

        <div class="mb-3 col-md-4">
            <label>Niveau</label>
            <input placeholder="Niveau" type="text" name="level" class="form-control" value="{{ old('level') }}" required>
        </div>

        <div class="mb-3 col-md-4">
            <label>Date d'embauche</label>
            <input placeholder="Date d'embauche" type="date" name="hire_date" class="form-control" value="{{ old('hire_date') }}" required>
        </div>
    </div>

    <div class="row">
        <div class="mb-3 col-md-4">
            <label>Statut</label>
            <select name="status" class="form-control">
                <option value="actif" {{ old('status') == 'actif' ? 'selected' : '' }}>Actif</option>
                <option value="en congé" {{ old('status') == 'en congé' ? 'selected' : '' }}>En congé</option>
                <option value="retiré" {{ old('status') == 'retiré' ? 'selected' : '' }}>Retiré</option>
            </select>
        </div>
    </div>

    <div class="mb-3 col-md-4" id="btns">
    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary" id="annuler">Annuler</a>
    </div>
</form>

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
</script>

</body>
</html>
