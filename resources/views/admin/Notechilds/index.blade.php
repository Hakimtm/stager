<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <h1>Notes Childs</h1>
     <!-- فلتر البحث -->
    <div class="container">
    <form action="{{ route('filterNotesChild') }}" method="get" class="mb-4 no-print">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="registration_number">Child Name</label>
                <input type="text" name="registration_number" id="registration_number" class="form-control"
                       placeholder="e.g. Ahmed" value="{{ request('registration_number') }}">
        </div>
        <button type="submit" class="btn btn-primary mt-4">Search</button>

    </form>
    @if(request('registration_number'))
    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>Registration Number</th>
                <th>Student</th>
                <th>Subject</th>
                <th>Grade</th>
                <th>Term</th>
                <th>Year</th>
                <th>Teacher</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registration_numbers as $note)
                <tr>
                    <td>{{ $note->child->registration_number ?? '-' }}</td>
                    <td>{{ $note->child->child_name ?? '-' }} {{ $note->child->child_surname ?? '' }}</td>
                    <td>{{ $note->subject->subject ?? '-' }}</td>
                    <td>{{ $note->note }}</td>
                    <td>{{ $note->period }}</td>
                    <td>{{ $note->year }}</td>
                    <td>
                        {{ $note->teacher->first_name ?? '-' }}
                        {{ $note->teacher->last_name ?? '' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">لا توجد نتائج.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endif

    </div>
</body>
</html>