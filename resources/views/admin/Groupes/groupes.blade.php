<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Groupes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding-top: 20px;
        }

        .container {
            max-width: 90%;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #343a40;
        }

        .alert {
            margin-top: 20px;
        }

        .alert-warning {
            background-color: #fce8a6;
            color: #856404;
            border-color: #ffeeba;
        }

        table {
            margin-top: 20px;
            width: 100%;
        }

        .table th,
        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .table-bordered {
            border: 1px solid #ddd;
        }

        .btn {
            margin-right: 10px;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .actions-form {
            display: inline;
        }

        .actions-form button {
            padding: 5px 15px;
        }

        .table-striped tbody tr:nth-child(odd) {
            background-color: #f2f2f2;
        }

        .table-striped tbody tr:nth-child(even) {
            background-color: #e9ecef;
        }

        .table th,
        .table td {
            padding: 15px;
        }

        .table thead {
            background-color: #007bff;
            color: white;
        }

        .table tbody tr:hover {
            background-color: #d1ecf1;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Liste des Groupes</h1>
        <form action="">
            
        </form>
        @if($table->isEmpty())
        <div class="alert alert-warning">
            Aucune donnée disponible.
        </div>
        @else
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nom de l'enfant</th>
                    <th>Prénom de l'enfant</th>
                    <th>Nom des parents</th>
                    <th>Prénom des parents</th>
                    <th>Email de l'enfant</th>
                    <th>Numéro d'enregistrement</th>
                    <th>Niveau éducatif</th>
                    <th>Date d'enregistrement</th>
                    <th>Date de paiement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($table as $item)
                <tr>
                    <td>{{ $item->child_name }}</td>
                    <td>{{ $item->child_surname }}</td>
                    <td>{{ $item->parents_name }}</td>
                    <td>{{ $item->parents_surname }}</td>
                    <td>{{ $item->child_email }}</td>
                    <td>{{ $item->registration_number }}</td>
                    <td>{{ $item->Educational_level }}</td>
                    <td>{{ $item->date_registration}}</td>
                    <td>{{ $item->date_payment }}</td>
                    <td>
                        <a href="{{ route('listfinal.edit', $item->id) }}" class="btn btn-success">Modifier</a>
                        <form action="{{ route('listfinal.destroy', $item->id) }}" method="POST" class="actions-form" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
