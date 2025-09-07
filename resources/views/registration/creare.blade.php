<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyWebsite</title>

  <link rel="icon" href="{{ Storage::url('photos/logo.png') }}" type="image/png">

  <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background:rgb(224, 223, 223);
    }

    header {
        background-color: rgb(74, 146, 217);
        color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
    }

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

        /**--------------------------- */
        .register-container {
            background-color: rgb(3, 38, 73);
            border-radius: 10px;
            box-shadow: 0 25px 25px rgba(27, 26, 26, 0.1);
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
        }

        .register-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: white;
            
        }

        .form-label{
          color: black;
          font-weight: bold;
        }
        .form-control {
            border-radius: 10px;
            box-shadow: none;
            border: 1px solid #ccc;
            width: 100%;
            border: 2px solid black;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-danger {
            width: 25%;
            /* border-radius: 5px;
            background-color: #007bff; */
            border: none;
            padding: 12px;
            font-size: 16px;
            
        }

        .btn-danger:hover {
            background-color:rgb(4, 71, 4);
            color: orange;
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
        .container .card-body {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 30px;
        background-color: rgb(3, 38, 73);
        color: white;
      }

      .custom-alert {
        position: fixed;
        top: 70px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(40, 167, 69, 0.95); /* لون أخضر ناعم */
        color: white;
        padding: 15px 25px;
        border-radius: 10px;
        font-size: 18px;
        z-index: 9999;
        transition: opacity 1s ease;
        opacity: 1;
        width: 700px;
      }
      #carts{
        box-shadow: 0px 0px 2px 2px rgb(8, 8, 8);
        background: rgba(212, 212, 212, 0.95); /* لون أخضر ناعم */
        border-radius: 10px;
        border: 3px solid black;
      }
      
  </style>
</head>
<body>
    <!--Header------------------------------------------------------------------------------------------------------>
    @include('header')  

    <!--Container------------------------------------------------------------------------------------------------------>
    <div class="container my-5" >
    <h2 class="text-center text-primary mb-4" style="font-size: 40px;margin-top:-30px">Formulaire d'inscription 📑</h2>
    <form action="{{route('registration.store')}}" method="post" enctype="multipart/form-data">
    @csrf 
    <div class="row g-4">
      <!-- Father's Box -->

       <!-- Display Success Message -->
       @if(session('success'))
          <div id="success-alert" class="custom-alert shadow">
            <div class="d-flex align-items-center">
              <div class="me-3">
                ✅
              </div>
              <div>
                {{ session('success') }}
              </div>
            </div>
          </div>
        @endif

        

          @if(session('error'))
      <div id="error-alert" class="alert alert-danger alert-dismissible fade show shadow" role="alert">
        <div class="d-flex align-items-center">
          <div class="me-3">
            <i class="bi bi-x-circle-fill" style="font-size: 1.5rem;"></i>
          </div>
          <div style="color: red; font-weight: bold;">
            {{ session('error') }}
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
      
          <!-- Informations des parents -->
          <div class="row-md-6">
          <div class="card h-100  " id="carts">
            <h4 class="card-header bg-dark text-white text-center" >Informations des parents 👪</h4>
            <div class="d-flex justify-content-center">
              <table  >
              <tr>
                  <td style="padding: 10px;"><label class="form-label">Nom <span class="spanss">*</span></label></td>
                  <td style="padding: 10px;"><input type="text" class="form-control" name="parents_name" required></td>
                  <td style="padding: 10px;"><label class="form-label">Prénom <span class="spanss">*</span></label></td>
                  <td style="padding: 10px;"><input type="text" class="form-control" name="parents_surname" required></td>
                  <td style="padding: 10px;"><label class="form-label">Adresse <span class="spanss">*</span></label></td>
                  <td style="padding: 10px;"><input type="text" class="form-control" name="parents_address" required></td>
                </tr>
                <tr>
                  <td style="padding: 10px;"><label class="form-label">Numéro de téléphone <span class="spanss">*</span></td>
                  <td style="padding: 10px;"><input type="number" class="form-control" name="parents_phone" required></td>
                  <td style="padding: 10px;"><label class="form-label">Email</label></td>
                  <td style="padding: 10px;"><input type="email" class="form-control" name="parents_email"></td>
                  
                </tr>
              </table>
              <!-- <div class="mb-3">
                <label class="form-label">Nom <span class="spanss">*</span></label>
                <input type="text" class="form-control" name="parents_name" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Prénom <span class="spanss">*</span></label>
                <input type="text" class="form-control" name="parents_surname" required>
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Adresse <span class="spanss">*</span></label>
                <input type="text" class="form-control" name="parents_address" required>
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Numéro de téléphone <span class="spanss">*</span></label>
                <input type="text" class="form-control" name="parents_phone" required>
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="parents_email">
              </div> -->
            </div>
          </div>
        </div>

  <!-- Child Info -->
 <!-- Informations de l'enfant -->
 <div class="row-md-6">
          <div class="card h-100 " id="carts">
            <h4 class="card-header bg-dark text-white text-center">Informations de l’enfant 👩🧑</h4>
            <div class="d-flex justify-content-center">
              <table>
              <tr>
                  <td style="padding: 10px;"><label class="form-label">Nom <span class="spanss">*</span></label></td>
                  <td style="padding: 10px;"><input type="text" class="form-control" name="child_name" required></td>
                  <td style="padding: 10px;"><label class="form-label">Prénom <span class="spanss">*</span></label></td>
                  <td style="padding: 10px;"><input type="text" class="form-control" name="child_surname" required></td>
                  <td style="padding: 10px;"><label type="text" class="form-label">Date de naissance <span class="spanss">*</span></label></td>
                  <td style="padding: 10px;"><input type="date" class="form-control" name="child_birthdate" required></td>
                </tr>
                <tr>
                  <td style="padding: 10px;"><label class="form-label">Adresse <span class="spanss">*</span></label></td>
                  <td style="padding: 10px;"><input type="text" class="form-control" name="child_address" required></td>
                  <td style="padding: 10px;"><label class="form-label">Niveau scolaire <span class="spanss">*</span></label></td>
                  <td style="padding: 10px;"><select class="form-control" name="Educational_level">
                          <option value="1ère Année">1ère Année</option>
                          <option value="2ème Année">2ème Année</option>
                          <option value="3ème Année">3ème Année</option>
                          <option value="4ème Année">4ème Année</option>
                          <option value="5ème Année">5ème Année</option>
                          <option value="6ème Année">6ème Année</option>
                      </select>
                  </td>
                  <td style="padding: 10px;"><label class="form-label">Numéro de téléphone</label></td>
                  <td style="padding: 10px;"><input type="number" class="form-control" name="child_phone"></td>
                </tr>
                <tr>
                  <td style="padding: 10px;"><label class="form-label">Email</label></td>
                  <td style="padding: 10px;"><input type="email" class="form-control" name="child_email"></td>
                  <td style="padding: 10px;"><label class="form-label">Photo <span class="spanss">*</span></label></td>
                  <td style="padding: 10px;"><input type="file" class="form-control" name="imager" required></td>
                  <td style="padding: 10px;"><label class="form-label">Numéro d'inscription</label></td>
                  <td style="padding: 10px;"><input type="text" class="form-control" name="registration_number" disabled></td>
                </tr>
              </table>
              <!-- <div class="mb-3">
                <label class="form-label">Nom <span class="spanss">*</span></label>
                <input type="text" class="form-control" name="child_name" required>
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Prénom <span class="spanss">*</span></label>
                <input type="text" class="form-control" name="child_surname" required>
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Date de naissance <span class="spanss">*</span></label>
                <input type="date" class="form-control" name="child_birthdate" required>
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Adresse <span class="spanss">*</span></label>
                <input type="text" class="form-control" name="child_address" required>
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Niveau scolaire <span class="spanss">*</span></label>
                <select class="form-control" name="Educational_level">
                  <option value="Grade1">1ère Année</option>
                  <option value="Grade2">2ème Année</option>
                  <option value="Grade3">3ème Année</option>
                  <option value="Grade4">4ème Année</option>
                  <option value="Grade5">5ème Année</option>
                  <option value="Grade6">6ème Année</option>
                </select>
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Numéro de téléphone</label>
                <input type="text" class="form-control" name="child_phone">
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="child_email">
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Photo <span class="spanss">*</span></label>
                <input type="file" class="form-control" name="imager" required>
              </div> -->
              <!-- <div class="mb-3">
                <label class="form-label">Numéro d'inscription</label>
                <input type="text" class="form-control" name="registration_number" disabled>
              </div> -->
            </div>
          </div>
        </div>
<!-- Submit -->

      <!--Submit Button-->
      <div class="col-12" style="text-align:center">
        <button type="submit" class="btn btn-danger" style="font-weight:bold;border-radius:50px">Envoyer</button>
      </div>
    </div>
  </form>
</div>



    <!--Footer------------------------------------------------------------------------------------------------------>
    @include('footer')  

    <script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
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
