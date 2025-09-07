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

.container input[type="text"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 1px solid #ccc;
  margin-right: 10px;
  font-size: 16px;
}
.container input[type="date"] {
  padding: 10px 15px;
  border-radius: 8px;
  border: 1px solid #ccc;
  margin-right: 10px;
  font-size: 16px;
}

.container button {
  background-color:rgb(255, 0, 0);
  padding: 10px 10px;
  width: 100px;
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
        @media print {
            .no-print {
                display: none !important;
            }
        }
        #btnedit{
            width: 100px;
            padding: 10px 10px;
            border-radius: 5px;
        }
  </style>
</head>
<body>

@include('headeradmin')  
   
    <!--Conteneur------------------------------------------------------------------------------------------------------>

<div class="container mt-5" id="container">
    <h1 class="mb-4">Liste des absences</h1>

    <a href="{{ route('absences.create') }}" class="btn btn-primary mb-3 no-print">Ajouter une absence</a>

    <!-- Formulaire de recherche -->
    <form method="GET" action="{{ route('absences.index') }}" class="mb-4 no-print">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label">Recherche</label>
                <input type="text" name="search" class="form-control" placeholder="Par numéro ou nom..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label for="date" class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Rechercher</button>
                <a href="{{ route('absences.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
            </div>
        </div>
    </form>

    <!-- Messages -->
     @if(session('success'))
        <div class="alert alert-info">{{ session('success') }}</div>
    @endif
    <!-- <script>
    @if(session('success'))
        alert(@json(session('success')));
    @endif
</script> -->


    <!-- Bouton d'impression -->
    <button onclick="printTable()" class="btn btn-outline-dark mb-3 no-print" style="width:250px">🖨️ Imprimer le tableau</button>

    <!-- Tableau -->
    <div class="table-responsive">
        <table class="table table-bordered " style="text-align: center;">
            <thead class="table-dark">
                <tr>
                    <th>Numéro d'inscription</th>
                    <th>Nom complet</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Remarque</th>
                    <th>Avertissement</th>
                    <th class="no-print">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($absences as $absence)
                    <tr>
                        <td>
                            {{ $absence->child?->registration_number ?? 'Enseignant' }}
                        </td>
                        <td>
                            @if ($absence->child)
                                {{ $absence->child->child_surname }} {{ $absence->child->child_name }}
                            @elseif ($absence->teacher)
                                {{ $absence->teacher->first_name }} {{ $absence->teacher->last_name }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $absence->date }}</td>
                        <td>{{ ucfirst($absence->status) }}</td>
                        <td>{{ $absence->note ?? '-' }}</td>
                        <td>
                            @if ($absence->warning)
                                <span class="badge bg-danger">Oui</span>
                            @else
                                <span class="badge bg-success">Non</span>
                            @endif
                        </td>
                        <td class="no-print">
                            <a href="{{ route('absences.edit', $absence->id) }}" class="btn btn-warning btn-sm" id="btnedit">Modifier</a>
                            <form action="{{ route('absences.destroy', $absence->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Aucune absence trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    <script>
        function printTable() {
            const tableContents = document.querySelector('.table').outerHTML;

            const printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Print Absence Table</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        @media print { .no-print { display: none !important; } }
                    </style>
                </head>
                <body>
                    <div class="container mt-5">
                        <h2 class="mb-4">Absence Records</h2>
                        ${tableContents}
                    </div>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        }
    </script>
    <!--Footer------------------------------------------------------------------------------------------------------>
    @include('footer')  

</body>
</html>
