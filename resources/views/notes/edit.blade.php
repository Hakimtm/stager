<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Grade</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Grade</h2>

        <form action="{{ route('notes.update', $note->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Student</label>
                <select name="child_id" class="form-control" required>
                    @foreach($childs as $child)
                        <option value="{{ $child->id }}" {{ $child->id == $note->child_id ? 'selected' : '' }}>
                            {{ $child->child_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Subject</label>
                <select name="subject_id" class="form-control" required>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ $subject->id == $note->subject_id ? 'selected' : '' }}>
                            {{ $subject->subject }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Grade</label>
                <input type="number" name="note" step="0.01" class="form-control" value="{{ $note->note }}" required>
            </div>

            <div class="mb-3">
                <label>Term</label>
                <select name="period" class="form-control">
                    <option value="First Term" {{ $note->period == 'First Term' ? 'selected' : '' }}>First Term</option>
                    <option value="Second Term" {{ $note->period == 'Second Term' ? 'selected' : '' }}>Second Term</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Academic Year</label>
                <input type="text" name="year" class="form-control" value="{{ $note->year }}" required>
            </div>

            <div class="mb-3">
                <label>Teacher (Optional)</label>
                <select name="teacher_id" class="form-control">
                    <option value="">None</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ $teacher->id == $note->teacher_id ? 'selected' : '' }}>
                            {{ $teacher->first_name }} {{ $teacher->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-success">Save Changes</button>
        </form>
    </div>
</body>
</html>
