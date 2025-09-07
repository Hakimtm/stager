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
  border: 2px solid black;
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
  background-color:rgb(231, 36, 10);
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
  </style>
</head>
<body>

@include('headeradmin')  
   
    <!--Container------------------------------------------------------------------------------------------------------>
    <div class="container mt-5" id="container">
        <h1 class="mb-4">Historque Absences </h1>
        
        <!-- Search Form -->
        <form method="GET" action="#" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search by operation, absence ID, child, or teacher..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-primary">Search</button>
            </div>
        </form>

        <!-- Absence Records Table -->
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Registration Number</th>
                    <th>Name</th>
                    <th>Teacher Name</th>
                    <th>Date</th>
                    <th>Note</th>
                    <th>Status</th>
                    <th>Operation</th>
                    <th>Performed At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td>{{ $log->child?->registration_number ?? 'N/A' }}</td>
                    <td>
                        @if ($log->child)
                            {{ $log->child->child_surname }} {{ $log->child->child_name }}
                        @elseif ($log->teacher)
                            {{ $log->teacher->last_name }} {{ $log->teacher->first_name }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if ($log->teacher)
                            {{ $log->teacher->last_name }} {{ $log->teacher->first_name }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $log->absence?->date ?? 'N/A' }}</td>
                    <td>{{ $log->absence->note ?? 'N/A' }}</td>
                    <td>
                        @if ($log->absence?->warning)
                            <span class="badge bg-danger">Yes</span>
                        @else
                            <span class="badge bg-success">No</span>
                        @endif
                    </td>
                    <td>{{ ucfirst($log->operation) }}</td>
                    <td>{{ $log->performed_at }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <!-- <div class="d-flex justify-content-center"> -->
        <div class="d-flex justify-content-center mt-4">
    @if ($logs->onFirstPage())
        <button class="btn btn-secondary me-2" disabled style="background-color:gray;color:black;font-weight:bold">
            <i class="bi bi-chevron-left"></i> Previous
        </button>
    @else
        <a href="{{ $logs->previousPageUrl() }}" class="btn btn-outline-secondary me-2" style="background-color:red;font-weight:bold;color:white">
            <i class="bi bi-chevron-left"></i> Previous
        </a>
    @endif

    @if ($logs->hasMorePages())
        <a href="{{ $logs->nextPageUrl() }}" class="btn btn-outline-primary"style="background-color:green;font-weight:bold;color:white">
            Next <i class="bi bi-chevron-right"></i>
        </a>
    @else
        <button class="btn btn-secondary" disabled style="background-color:gray;color:black;font-weight:bold">
            Next <i class="bi bi-chevron-right"></i>
        </button>
    @endif
    </div>
    </div>

    <!--Footer------------------------------------------------------------------------------------------------------>
    @include('footer')  



</body>
</html>
