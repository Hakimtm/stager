<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Absence Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Absence Details</h1>
        <a href="{{ route('absences.index') }}" class="btn btn-secondary mb-3">Back to List</a>

        <p><strong>Student/Teacher:</strong> {{ $absence->child->name ?? $absence->teacher->name }}</p>
        <p><strong>Date:</strong> {{ $absence->date }}</p>
        <p><strong>Status:</strong> {{ ucfirst($absence->status) }}</p>
        <p><strong>Note:</strong> {{ $absence->note ?? 'No note available' }}</p>
        <p><strong>Warning:</strong> {{ $absence->warning ? 'Yes' : 'No' }}</p>
    </div>
</body>
</html>
