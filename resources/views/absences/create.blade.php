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
}
.container label{
    font-weight: bold;
}

.container input[type="text"] {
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
.container textarea {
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
.container input[type="checkbox"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 2px solid black;
  margin-right: 10px;
  font-size: 16px;
}


.container button {
  background-color:rgb(0, 89, 255);
  padding: 10px 18px;
  color: white;
  font-size: 16px;
  border-radius: 8px;
  border: none;
  transition: background-color 0.3s ease;
}

.container button:hover {
  background-color:rgb(30, 179, 0);
  color: black;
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
        #back:hover{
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
    <h1>Enregistrer une absence</h1>
    <a href="{{ route('absences.index') }}" class="btn btn-secondary mb-3" id="back">Retour à la liste</a><br>
        <h5 style="color:red">Veuillez choisir soit l'élève soit l'enseignant, mais pas les deux à la fois.</h5><br>
    <form action="{{ route('absences.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="child_id" class="form-label">Élève</label>
                <select name="child_id" class="form-select" >
                    <option value="">Sélectionner un élève</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}">{{ $student->child_name }} {{ $student->child_surname }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="teacher_id" class="form-label">Enseignant</label>
                <select name="teacher_id" class="form-select" >
                    <option value="">Sélectionner un enseignant</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->first_name }} {{ $teacher->last_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="status" class="form-label">Statut</label>
                <select name="status" class="form-select" required>
                    <option value="present">Présent</option>
                    <option value="absent">Absent</option>
                    <option value="late">En retard</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="note" class="form-label">Remarque</label>
                <textarea name="note" class="form-control" rows="3"></textarea>
            </div>

            <div class="col-md-4 mb-3 d-flex align-items-center">
                <div class="form-check mt-4">
                    <input type="checkbox" name="warning" value="1" class="form-check-input" id="warning">
                    <label for="warning" class="form-check-label">Avertissement</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Soumettre</button>
    </form>
</div>

    <!--Footer------------------------------------------------------------------------------------------------------>
    @include('footer')  
