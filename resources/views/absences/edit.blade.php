<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Absence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Edit Absence</h1>
        <a href="{{ route('absences.index') }}" class="btn btn-secondary mb-3">Back to List</a>

        <form action="{{ route('absences.update', $absence->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="child_id" class="form-label">Student</label>
                <select name="child_id" class="form-select">
                    <option value="">Select Student</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" {{ $absence->child_id == $student->id ? 'selected' : '' }}>{{ $student->child_name }} {{ $student->child_surname }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="teacher_id" class="form-label">Teacher</label>
                <select name="teacher_id" class="form-select">
                    <option value="">Select Teacher</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ $absence->teacher_id == $teacher->id ? 'selected' : '' }}>{{ $teacher->first_name }} {{ $teacher->last_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ $absence->date }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="present" {{ $absence->status == 'present' ? 'selected' : '' }}>Present</option>
                    <option value="absent" {{ $absence->status == 'absent' ? 'selected' : '' }}>Absent</option>
                    <option value="late" {{ $absence->status == 'late' ? 'selected' : '' }}>Late</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="note" class="form-label">Note</label>
                <textarea name="note" class="form-control" rows="3">{{ $absence->note }}</textarea>
            </div>

            <div class="mb-3">
                <label for="warning" class="form-label">Warning</label>
                <input type="checkbox" name="warning" value="1" {{ $absence->warning ? 'checked' : '' }}>
            </div>

            <button type="submit" class="btn btn-warning">Update</button>
        </form>
    </div>
</body>
</html>
