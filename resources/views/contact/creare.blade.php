<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyWebsite</title>

  <link rel="icon" href="{{ Storage::url('imager/icon.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f4f4;
    }

    header {
      background-color: rgb(3, 38, 73);
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
    }
    .container h2{
      font-size: 50px;
      font-weight: bold;
    }
    .container h4{
      font-size: 30px;
      font-weight: bold;
    }
    .container p{
     color: gray;
     font-weight: bold;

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
        
      /*--------------------------------------------------------------------*/
      .contact-section {
        padding: 60px 0;
      }

      .contact-form {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        padding: 30px;
        background-color: rgb(3, 38, 73);
        color: white;
      }


      .map-container {
        margin-top: 50px;
        height: 400px;
        border-radius: 10px;
      }
      #span{
        color: orange;
        font-size: 30px;
        font-weight: bold;
      }
      .custom-alert {
        position: fixed;
        top: 20px;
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
        min-width: 250px;
      }

  </style>
</head>
<body>

@include('header')  
   
    <!--Container------------------------------------------------------------------------------------------------------>
    <div class="imager">
        <img src="{{ Storage::url('imager/appel.jpg') }}" height="550px" class="d-none d-md-block w-100" >
        </div>
        <div class="container">
               <!-- Contact Section -->
    
    <div id="contact" class="contact-section">
      <div class="container">
      <h2 class="text-center mb-4">~~~~~~~~~~ Contactez-nous ~~~~~~~~~~</h2>

<p class="lead text-center">Nous serions ravis de vous entendre. N'hésitez pas à nous contacter pour toute question ou retour.</p>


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

        <!-- Contact Section -->
      <div class="row justify-content-center align-items-center" style="margin-top: 50px;border-radius: 10px;background-color:rgb(7, 82, 179)" >

        <!-- نموذج الاتصال على اليمين -->
        <div class="col-md-6">
    <div class="contact-form p-4" style="background-color:rgb(7, 82, 179)">
        <h4 class="mb-4" style="color:black">Prenez Contact</h4>
        <form action="{{ route('contact.index') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Votre Nom <span id="span">*</span></label>
                <input type="text" class="form-control" name='name' id="name" placeholder="Entrez votre nom" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Votre Email</label>
                <input type="email" class="form-control" name='email' id="email" placeholder="Entrez votre email">
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Votre Téléphone <span id="span">*</span></label>
                <input type="text" class="form-control" name="phone" id="phone" 
       placeholder="Entrez votre téléphone" 
       pattern="[0-9]{10,10}" maxlength="10" required>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Votre Message <span id="span">*</span></label>
                <textarea class="form-control" name='messager' id="message" rows="4" placeholder="Votre message" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Envoyer le Message</button>
        </form>
    </div>
</div>


        <!-- الصورة على اليسار -->
        <div class="col-md-4" >
          <img src="{{ Storage::url('imager/childContact.png') }}" alt="Contact Us" style="width: 75%;">
        </div>
        </div>

        <br/>
        <!-- Contact Info -->
        <div class="contact-info text-center">
        <h4>Informations de Contact</h4>
        <p><strong>Adresse :</strong> 1234 Nom de Rue, Ville, Pays</p>
        <p><strong>Téléphone :</strong> +123 456 7890</p>
        <p><strong>Email :</strong> MonSiteWeb@gmail.com</p>
    </div>


        <!-- Map -->
        <div class="map-container">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2949.705760689831!2d-2.9235261!3d35.1464623!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd77a7cf5946705b%3A0xd47446650be9d0fc!2sOFPPT%20ISTA%20Nador!5e0!3m2!1sen!2sin!4v1655088661353!5m2!1sen!2sin" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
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
