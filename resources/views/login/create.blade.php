<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - École Privée</title>

  <link rel="icon" href="{{ Storage::url('imager/ecole.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(120deg, #f5f7fa, #eaf1f8);
    }

    .login-card {
      display: flex;
      width: 900px;
      max-width: 95%;
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .form-side {
      width: 50%;
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-side h2 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: 700;
      color: #333;
    }

    .form-side img.logo {
      display: block;
      margin: 0 auto 20px;
      max-width: 120px;
    }

    .input-group {
      position: relative;
      margin-bottom: 25px;
    }

    .input-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #333;
      font-size: 15px;
    }

    .input-group i {
      position: absolute;
      left: 15px;
      top: 42px;
      color: #888;
      font-size: 18px;
    }

    .input-group input {
      width: 100%;
      padding: 12px 20px 12px 42px;
      border-radius: 10px;
      border: 1px solid #ced4da;
      background: #f1f1f1;
      transition: all 0.3s ease;
      font-size: 15px;
    }

    .input-group input:focus {
      outline: none;
      background: #fff;
      border: 2px solid #007bff;
      box-shadow: 0 0 8px rgba(0,123,255,0.3);
    }

    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      cursor: pointer;
      font-weight: bold;
      transition: all 0.3s ease;
    }

    .btn-primary {
      background: #007bff;
      color: white;
    }

    .btn-primary:hover {
      background: #0056b3;
    }

    #return {
      background: #444;
      margin-top: 10px;
      color: white;
    }

    #return:hover {
      background: #e63946;
    }

    .image-side {
      width: 50%;
      background: url('{{ Storage::url("imager/ecole.png") }}') no-repeat center center/cover;
    }

    #error-alert {
      opacity: 1;
      transition: opacity 1s ease-out;
    }

    #error-alert.fade-out {
      opacity: 0;
    }

    @media (max-width: 768px) {
      .login-card {
        flex-direction: column;
      }

      .form-side, .image-side {
        width: 100%;
        height: auto;
      }

      .image-side {
        height: 200px;
      }

      .form-side {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

<div class="login-card">
  <!-- Partie formulaire -->
  <div class="form-side">
    <img src="{{ Storage::url('imager/user.jpg') }}" class="logo" alt="École Logo">
    <h2>Connexion</h2>

    @if(session('error'))
    <div id="error-alert" class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-x-circle-fill me-2"></i>
      <strong>{{ session('error') }}</strong>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <form action="{{ route('loginchild.store') }}" method="post">
      @csrf
      <div class="input-group">
        <label for="email">Login</label>
        <i class="bi bi-envelope-fill"></i>
        <input type="text" id="email" name="email" placeholder="Entrez votre login" required>
      </div>

      <div class="input-group">
        <label for="password">Mot de passe</label>
        <i class="bi bi-lock-fill"></i>
        <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
      </div>

      <button type="submit" class="btn btn-primary">Se connecter</button>
      <a href="/" class="btn" id="return">Se déconnecter</a>

      <p class="text-center mt-3" style="font-size: 14px; color: #555;">
        Mot de passe oublié ? 
        <a href="{{ route('contact.create') }}" style="color: #0a58ca; text-decoration: underline;">Contactez l'administration</a>.
      </p>
    </form>
  </div>

  <!-- Partie image -->
  <div class="image-side"></div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const alert = document.getElementById('error-alert');
    if (alert) {
      setTimeout(() => {
        alert.classList.add('fade-out');
        setTimeout(() => alert.remove(), 1000);
      }, 5000);
    }
  });
</script>

</body>
</html>
