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
  background-color:rgb(6, 179, 0);
  color: black;
  font-weight: bold;
}

   
.container label{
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
            font-weight: bold;
            color: black;
        }
  </style>
</head>
<body>

@include('headeradmin')  
   
    <!--Container------------------------------------------------------------------------------------------------------>
    <div class="container mt-5" id="container">
        <h2 class="mb-4 text-center">✏️ Edit Subject</h2>

        {{-- Back Button --}}
        <div class="mb-3 text-end">
            <a href="{{ route('subjects.index') }}" class="btn btn-secondary" id="back">← Back to List</a>
        </div>

        {{-- Display Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>There were some problems with your input:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Edit Form --}}
        <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="level" class="form-label">Level</label>
        <input type="text" class="form-control" id="level" name="level" value="{{ old('level', $subject->level) }}" required>
    </div>

    <div class="mb-3">
        <label for="subject" class="form-label">Subject Name</label>
        <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject', $subject->subject) }}" required>
    </div>

    <div class="mb-3">
        <label for="type" class="form-label">Type</label>
        <select class="form-select" id="type" name="type" required>
            <option value="core" {{ $subject->type == 'core' ? 'selected' : '' }}>Core</option>
            <option value="additional" {{ $subject->type == 'additional' ? 'selected' : '' }}>Additional</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">💾 Update Subject</button>
</form>

    </div>

    {{-- Bootstrap JS (optional) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!--Footer------------------------------------------------------------------------------------------------------>
    @include('footer')  



</body>
</html>
