<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyWebsite</title>

  <link rel="icon" href="{{ Storage::url('imager/icon.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">

  <style>
  

   
    .logo {
      font-size: 24px;
      font-weight: bold;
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
    }

    .extra-menu {
    position: relative;
    }

    .dropdown {
    position: absolute;
    top: 50px; /* Adjust this value as needed */
    right:0px;
    background-color: #222;
    border-radius: 5px;
    padding: 10px 0;
    min-width: 160px;
    display: none;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    z-index: 9999; /* Ensures the dropdown is above other content */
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
        /**--------------------------- */
        .register-container {
            background-color: rgb(3, 38, 73);
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
        }

        .register-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: white;
        }

        .form-control {
            border-radius: 5px;
            box-shadow: none;
            border: 1px solid #ccc;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-primary {
            width: 100%;
            border-radius: 5px;
            background-color: #007bff;
            border: none;
            padding: 12px;
            font-size: 16px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }
        .welcom h3{
            text-align: center;
            color:rgb(0, 3, 179);
            font-size: 50px;
            font-weight: bold;
        }
        .spanss{
            color: red;
            font-size: 30px;
        }
        label{
            color: white;
        }
        .card-title{
          color: black;
        }
        .card{
          border: 4px solid black;
          /* background-color:rgb(215, 216, 218); */
          margin-top: -15px;
        }
        .card:hover{
          background-color: rgb(50, 221, 15);
          p{
            color: black;
          }
          h5{
            color: red;
          }
          h4{
            color: blue;
          }
        }
        p{
          color: red;
          font-weight: bold;
        }
  </style>
</head>
<body>

    <!--Header------------------------------------------------------------------------------------------------------>
  <header>
    @include('headeradmin')
  </header>
    <!--Container------------------------------------------------------------------------------------------------------>
      <!--{{route('affichageListRegistred')}}-->
<div class="container mt-5">
  <div class="row g-4">
    <a href="{{route('affichageListRegistred')}}" style="text-decoration:none">
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 " id="color_carts">
        <div class="card-body text-center">
          <h5 class="card-title" style="margin-top:25px">Liste des inscrits</h5>
          <p class="card-text fs-3">{{ $listiscription }}</p>
        </div>
    </div>
    </a>
  </div>

    <div class="col-md-6 col-lg-3">
     <a href="{{ route('showWaitingList') }}"  style="text-decoration:none">
     <div class="card text-white  h-100 shadow">
        <div class="card-body text-center">
          <h5 class="card-title" style="margin-top:25px">Liste d'admission provisoire</h5>
          <p class="card-text fs-3">{{ $waiting }}</p>
        </div>
      </div>
     </a>
    </div>

    <div class="col-md-6 col-lg-3">
    <a href="{{route('listfinal.index')}}" style="text-decoration:none">
    <div class="card text-white  h-100 ">
        <div class="card-body text-center">
          <h5 class="card-title" style="margin-top:25px">Liste finale</h5>
          <p class="card-text fs-3">{{ $listfinal }}</p>
        </div>
      </div>
    </a>
    </div>

    <div class="col-md-6 col-lg-3">
      <a href="{{ route('payement.index') }}" style="text-decoration:none">
      <div class="card text-white  h-100 ">
        <div class="card-body text-center">
          <h5 class="card-title">Historique des paiements</h5>
          <p class="card-text fs-3">15</p>
        </div>
      </div>
    </div>
      </a>
  </div>
    
  <br>
      <!--*------------------------------------------------------------>
      <div class="row g-4">
    <div class="col-md-6 col-lg-3">
    <a href="{{ route('contact.index') }}" style="text-decoration:none">
      <div class="card text-white  h-100 ">
        <div class="card-body text-center">
          <h5 class="card-title">Réclamations et Messages</h5>
          <p class="card-text  fs-3">{{ $contact }}</p>
        </div>
      </div>
      </a>
    </div>

    <div class="col-md-6 col-lg-3">
      <a href="{{ route('CountunPaid') }}" style="text-decoration:none">
      <div class="card text-white  h-100 ">
        <div class="card-body text-center">
          <h5 class="card-title">Payments Management</h5>
          <p class="card-text fs-3">{{ $unpaidCount }}</p>
        </div>
      </div>
      </a>
    </div>

    <div class="col-md-6 col-lg-3">
      <a href="{{ route('groups.index') }}" style="text-decoration:none">
      <div class="card text-white  h-100 ">
        <div class="card-body text-center">
        <!-- <h5 class="card-title">Groups</h5> -->
        <h5 class="card-title" style="margin-top:25px">Groups</h5>
        </div>
      </div>
      </a>
    </div>

    <div class="col-md-6 col-lg-3">
      <a href="{{ route('subjects.index') }}"  style="text-decoration:none">
      <div class="card text-white  h-100 ">
        <div class="card-body text-center">
          <h5 class="card-title">Matières</h5>
          <p class="card-text fs-3">{{ $subject }}</p>
        </div>
      </div>
      </a>
    </div>
  </div>
<br>
        <!--*------------------------------------------------------------>
        <div class="row g-4">
    <div class="col-md-6 col-lg-3">
      <a href="{{ route('teachers.index') }}" style="text-decoration:none">
      <div class="card text-white h-100 shadow">
        <div class="card-body text-center">
          <h5 class="card-title">Enseignants</h5>
          <p class="card-text fs-3">{{ $teacher }}</p>
        </div>
      </div>
      </a>
    </div>

    <div class="col-md-6 col-lg-3">
     <a href="{{ route('absences.index') }}"  style="text-decoration:none">
     <div class="card text-white  h-100 shadow">
        <div class="card-body text-center">
          <h5 class="card-title">Absences</h5>
          <p class="card-text fs-3">{{ $absence }}</p>
        </div>
      </div>
     </a>
    </div>

    <div class="col-md-6 col-lg-3">
      <a href="{{ route('absencehistorique.index') }}" style="text-decoration:none">
      <div class="card text-white  h-100 shadow">
        <div class="card-body text-center">
          <h5 class="card-title">Historique Absences</h5>
          <p class="card-text fs-3">{{ $absencehistorique }}</p>
        </div>
      </div>
      </a>
    </div>

    <div class="col-md-6 col-lg-3">
      <a href="{{ route('loginchild.create') }}" style="text-decoration:none">
      <div class="card text-white h-100 shadow" style="background-color:red">
        <div class="card-body text-center">
          <h4 class="card-title" style="font-size:50px">Sortie</h4>
        </div>
      </div>
      </a>
    </div>
  </div>
</div>
<br>
    <!--Footer------------------------------------------------------------------------------------------------------>
    @include ('footer')
    <script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
<script>
        document.addEventListener('DOMContentLoaded', function () {
            const currentMonth = new Date().toISOString().slice(0, 7); // YYYY-MM
            const lastGeneratedMonth = localStorage.getItem('lastGeneratedMonth');

            if (lastGeneratedMonth !== currentMonth) {
                fetch('/generate-monthly-payments', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Paiements générés :', data.message);
                    localStorage.setItem('lastGeneratedMonth', currentMonth);
                })
                .catch(error => {
                    console.error('Erreur lors de la génération des paiements mensuels :', error);
                });
            }
        });
    </script>
