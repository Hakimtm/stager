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
  padding: 40px 30px;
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
  /* text-align: center; */
}

.container input[type="text"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 2px solid black;
  margin-right: 10px;
  font-size: 16px;
}

.container textarea {
  padding: 10px 15px;
  border-radius: 8px;
  border: 2px solid black;
  margin-right: 10px;
  font-size: 16px;
}


.container select{
  padding: 10px 15px;
  border-radius: 8px;
  border: 2px solid black;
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
        #btnvalider:hover{
            background-color: green;
            color: white;
            font-weight: bold;
        }
        #btnvalider{
            font-weight: bold;
            color: black;
        }
        #btnretour{
            background-color: red;
            color: black;
            font-weight: bold;
        }
  </style>
</head>
<body>

@include('headeradmin')  
   
    <!--Container------------------------------------------------------------------------------------------------------>
    <div class="container mt-5" id="container">
    <div class="card shadow rounded-3">
        <div class="card-header bg-primary text-white">
            <h4>Détails de l'enfant</h4>
        </div>
        <div class="card-body">
            <ul class="list-group" style="background-color:black">
                <li class="list-group-item text-center">
                <img src="{{Storage::url('photos/'.$table->imager)}}" alt="kkkk" name="">
                </li>
                <li class="list-group-item"><strong>Nom de l'enfant :</strong> {{ $table->child_name }} {{ $table->child_surname }}</li>
                <li class="list-group-item"><strong>Nom du parent :</strong> {{ $table->parents_name }} {{ $table->parents_surname }}</li>
                <li class="list-group-item"><strong>Date d'inscription :</strong> {{ $table->date_registration }}</li>
                <li class="list-group-item"><strong>Date de paiement :</strong> {{ $table->date_payment }}</li>
                <li class="list-group-item"><strong>Email de l'enfant :</strong> {{ $table->child_email }}</li>
                <li class="list-group-item"><strong>Mot de passe :</strong> {{ $table->password }}</li>
                <li class="list-group-item"><strong>Number phone :</strong> {{ $table->parents_phone }}</li>
                <li class="list-group-item"><strong>Niveau scolaire :</strong> {{ $table->Educational_level }}</li>
                <li class="list-group-item"><strong>Numéro d'inscription :</strong> {{ $table->registration_number }}</li>
                <li class="list-group-item"><strong>Groupe :</strong> {{ $table->Group }}</li>
            </ul>
        <br>
            <form action="{{ route('payement.store')}}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="child_id" class="form-label">ID de l'enfant</label>
        <input type="text" name="child_id" class="form-control" value="{{$table->id}}" readonly>
    </div>

    <div class="mb-3">
        <label for="montant" class="form-label">Montant</label>
        <input type="text" name="Paiement" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="commentaire" class="form-label">Commentaire</label>
        <textarea name="status" class="form-control" rows="3" placeholder="Ex: payé en espèces">valider</textarea>
    </div>

    <div class="mb-3">
        <label for="month" class="form-label">Mois</label>
        <select name="Month" class="form-select" required>
            <option value="">-- Choisir le mois --</option>
            <option value="Janvier">Janvier</option>
            <option value="Février">Février</option>
            <option value="Mars">Mars</option>
            <option value="Avril">Avril</option>
            <option value="Mai">Mai</option>
            <option value="Juin">Juin</option>
            <option value="Juillet">Juillet</option>
            <option value="Août">Août</option>
            <option value="Septembre">Septembre</option>
            <option value="Octobre">Octobre</option>
            <option value="Novembre">Novembre</option>
            <option value="Décembre">Décembre</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success" id="btnvalider">Valider le paiement</button>
    <a href="{{ route('listfinal.index') }}" class="btn btn-secondary ms-2" id="btnretour">Retour</a>
</form>
        </div>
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
</script>

</body>
</html>
