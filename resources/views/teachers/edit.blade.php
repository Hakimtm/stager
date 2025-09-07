<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier enseignant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <div class="container">
        <h2 class="mb-4">Modifier l'enseignant</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Imager</label>
                <img src="{{ Storage::url('photos/'.$teacher->imager) }}" width="50px">
                <input type="file" name="imager" class="form-control" value="{{ old('imager', $teacher->imager) }}" required>
            </div>

            <div class="mb-3">
                <label>Prénom</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $teacher->first_name) }}" required>
            </div>
     
            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $teacher->last_name) }}" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->email) }}" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="text" name="password" class="form-control" value="{{ old('password', $teacher->password) }}" required>
            </div>

            <div class="mb-3">
                <label>Téléphone</label>
                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $teacher->phone_number) }}">
            </div>

            <div class="mb-3">
                <label>Adresse</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $teacher->address) }}">
            </div>

            <div class="mb-3">
                <label>Matière</label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject', $teacher->subject) }}" required>
            </div>

            <div class="mb-3">
                <label>Niveau</label>
                <input type="text" name="level" class="form-control" value="{{ old('level', $teacher->level) }}" required>
            </div>

            <div class="mb-3">
                <label>Date d'embauche</label>
                <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', $teacher->hire_date->format('Y-m-d')) }}" required>
            </div>


            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>

</body>
</html>
