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
        .container h2{
            text-align: center;
            color:rgb(0, 2, 102);
            font-size: 50px;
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

    <!--Header------------------------------------------------------------------------------------------------------>
  <header>
  @include('headeradmin')
  </header>

    <!--Container------------------------------------------------------------------------------------------------------>
    <div class="container mt-5" id="container">
    <h2 class="text-center">📞 Contact List</h2>

    @foreach ($contacts as $contact)
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-primary text-white">
                {{ $contact->name }}
            </div>
            <div class="card-body bg-white">
                <p><strong>Email:</strong> {{ $contact->email }}</p>
                <p><strong>Phone:</strong> {{ $contact->phone }}</p>
                <p><strong>Message:</strong> {{ $contact->messager }}</p>

                <form action="{{ route('contact.destroy', $contact->id) }}" method="POST" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        🗑️ Delete
                    </button>
                </form>
            </div>
        </div>
    @endforeach
</div>


    <!--Footer------------------------------------------------------------------------------------------------------>
        @include('footer')
    <script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
