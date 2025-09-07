<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Enfants Inscrits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h1 {
            text-align: center;
            color: #343a40;
            margin-bottom: 30px;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        }

        table {
            margin-top: 20px;
        }

        thead {
            background-color: #343a40;
            color: #ffffff;
        }

        th, td {
            text-align: center;
            vertical-align: middle;
        }

        img {
            border-radius: 5px;
        }

        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="mb-4">Liste des Enfants Inscrits</h1>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom de l'enfant</th>
                <th>Prénom de l'enfant</th>
                <th>Nom du parent</th>
                <th>Prénom du parent</th>
                <th>Date d'inscription</th>
                <th>Date de paiement</th>
                <th>Email de l'enfant</th>
                <th>Niveau éducatif</th>
                <th>Numéro d'inscription</th>
                <th>Groupe</th>
                <th>Image</th>
                <th>Statut</th>
                <th>Dernière mise à jour</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($table as $child)
                <tr>
                    <td>{{ $child->id }}</td>
                    <td>{{ $child->child_name }}</td>
                    <td>{{ $child->child_surname }}</td>
                    <td>{{ $child->parents_name }}</td>
                    <td>{{ $child->parents_surname }}</td>
                    <td>{{ $child->date_registration }}</td>
                    <td>{{ $child->date_payment }}</td>
                    <td>{{ $child->child_email }}</td>
                    <td>{{ $child->Educational_level }}</td>
                    <td>{{ $child->registration_number }}</td>
                    <td>{{ $child->Group }}</td>
                    <td>
                        @if($child->imager)
                            <img src="{{ asset('storage/photos/' . $child->imager) }}" alt="Image" width="50">
                        @else
                            Pas d'image
                        @endif
                    </td>
                    <td>{{ $child->status }}</td>
                    <td>{{ $child->updated_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>
