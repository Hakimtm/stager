<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade List</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Grade List</h2>

    <!-- زر إضافة نقطة -->
    <a href="{{ route('notes.create') }}" class="btn btn-primary mb-3">Add Grade</a>

    <!-- فورم الفلترة -->
    <form action="{{ route('filterNote') }}" method="get" class="mb-4">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="filterteacher">Teacher Name</label>
                <input type="text" name="filterteacher" id="filterteacher" class="form-control"
                       placeholder="e.g. Ahmed" value="{{ request('filterteacher') }}">
            </div>

            <div class="form-group col-md-6">
                <label for="filtersubject">Subject Name</label>
                <input type="text" name="filtersubject" id="filtersubject" class="form-control"
                       placeholder="e.g. Math" value="{{ request('filtersubject') }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary ml-2">Reset</a>
    </form>

    <!-- رسالة نجاح -->
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- جدول النقاط -->
    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>Registration_number</th>
                <th>Student</th>
                <th>Grade</th>
                <th>Subject</th>
                <th>Note</th>
                <th>Term</th>
                <th>Year</th>
                <th>Teacher</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($notes as $note)
                <tr>
                    <td>{{ $note->child->registration_number ?? '-' }}</td>
                    <td>{{ $note->child->child_name ?? '-' }}</td>
                    <td>{{ $note->child->Educational_level ?? '-' }}</td>
                    <td>{{ $note->subject->subject ?? '-' }}</td>
                    <td>{{ $note->note }}</td>
                    <td>{{ $note->period }}</td>
                    <td>{{ $note->year }}</td>
                    <td>
                        {{ $note->teacher->first_name ?? '-' }}
                        {{ $note->teacher->last_name ?? '' }}
                    </td>
                    <td>
                        <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('notes.destroy', $note->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No grades found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
