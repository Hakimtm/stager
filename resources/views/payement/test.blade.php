



<!DOCTYPE html>
< lang="en">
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
<>

@include('headeradmin')  
   <br><br><br>
    <!--Container------------------------------------------------------------------------------------------------------>
    
    <h2>Suivi des paiements mensuels</h2>

    <form action="{{ route('paiement.rechercher') }}" method="GET" style="text-align: center; margin-bottom: 20px;">
    <input type="text" name="query" placeholder="Rechercher un enfant..." 
           style="padding: 8px; width: 250px; border-radius: 5px; border: 1px solid #ccc;">
    <button type="submit" style="padding: 8px 12px; background-color: #3498db; color: white; border: none; border-radius: 5px;">
        🔍 Rechercher
    </button>
</form>


    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <table>
    <thead>
        <tr>
            <th>Nom de l'enfant</th>
            <th>registration_number</th>
            <th>Nombre de paiements impayés</th>
            <th>status</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($children as $enfant)
        <tr>
            <td>{{ $enfant->child_name }} - {{ $enfant->child_surname }}</td>
            <td>{{ $enfant->registration_number }}</td>
            <td>
            <a href="{{ route('details.unpaid', $enfant->child_id) }}">
    {{ $unpaidCounts[$enfant->child_id] }}
</a>

            </td>
            <td>
                @if ($unpaidCounts[$enfant->child_id] > 0)
                    <form action="{{ route('paiement.payerMois', $enfant->child_id) }}" method="POST">
                        @csrf
                        <button type="submit">💰 Payer un mois</button>
                    </form>
                @else
                    <span>✔️ Tous les mois sont payés</span>
                @endif
            </td>
        </tr>
    @endforeach
</tbody>
    <!--Footer------------------------------------------------------------------------------------------------------>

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

<head>
    <meta charset="UTF-8">
    <title>Suivi des paiements mensuels</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f8fa;
            margin: 30px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        .alert {
            background-color: #d4edda;
            color: #155724;
            padding: 10px 20px;
            border-radius: 5px;
            width: fit-content;
            margin: 0 auto 20px auto;
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(3, 3, 3, 0.9);
            background-color: #fff;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        button {
            background-color: #27ae60;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #219150;
        }

        span {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>



<br><br><br>
</table>
<br>
<br><br>
<footer>
    @include('footer')
</footer>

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

</body>
</html>
