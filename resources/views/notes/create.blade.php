<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une note</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Ajouter une nouvelle note</h2>

        <form action="{{ route('notes.store') }}" method="POST">
            @csrf

            <!-- Sélection de l'élève -->
            <div class="mb-3">
                <label>Enfant</label>
                <select name="child_id" class="form-control" required>
                    @foreach($childs as $child)
                        <option value="{{ $child->id }}">{{ $child->child_name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sélection de la matière -->
            <div class="mb-3">
                <label>Matière</label>
                <select name="subject" class="form-control" required>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->subject }}">{{ $subject->subject }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sélection du niveau scolaire -->
            <div class="mb-3">
                <label>Niveau scolaire</label>
                <select name="grade" class="form-control" required>
                    <option value="Grade 1">Grade 1</option>
                    <option value="Grade 2">Grade 2</option>
                    <!-- Ajoute d'autres options selon les niveaux disponibles -->
                </select>
            </div>

            <!-- Sélection du semestre -->
            <div class="mb-3">
                <label>Semestre</label>
                <select name="term" class="form-control" required>
                    <option value="First Term">Semestre 1</option>
                    <option value="Second Term">Semestre 2</option>
                </select>
            </div>

            <!-- Notes Semestre 1 (Semestre 1) -->
            <div class="mb-3" id="semester1_notes" style="display: none;">
                <label>Notes Semestre 1</label>
                <input type="number" name="grade1" class="form-control" min="0" max="20" step="0.01">
            </div>

            <!-- Notes Semestre 2 (Semestre 2) -->
            <div class="mb-3" id="semester2_notes" style="display: none;">
                <label>Notes Semestre 2</label>
                <input type="number" name="grade2" class="form-control" min="0" max="20" step="0.01">
            </div>

            <!-- Notes d'examen normal -->
            <div class="mb-3">
                <label>Examen 1</label>
                <input type="number" name="exam_note1" class="form-control" min="0" max="20" step="0.01">
            </div>

            <div class="mb-3">
                <label>Examen 2</label>
                <input type="number" name="exam_note2" class="form-control" min="0" max="20" step="0.01">
            </div>

            <div class="mb-3">
                <label>Examen 3</label>
                <input type="number" name="exam_note3" class="form-control" min="0" max="20" step="0.01">
            </div>

            <!-- Note de l'examen final -->
            <div class="mb-3">
                <label>Note de l'examen final</label>
                <input type="number" name="final_exam_note" class="form-control" min="0" max="20" step="0.01">
            </div>

            <!-- Année scolaire -->
            <div class="mb-3">
                <label>Année scolaire</label>
                <select name="academic_year" class="form-control" required>
                    @for ($year = 2025; $year <= 2050; $year++)
                        <option value="{{ $year }}-{{ $year + 1 }}">
                            {{ $year }}-{{ $year + 1 }}
                        </option>
                    @endfor
                </select>
            </div>

            <!-- Enseignant (optionnel) -->
            <div class="mb-3">
                <label>Enseignant (optionnel)</label>
                <select name="teacher_id" class="form-control">
                    <option value="">Aucun</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->first_name }} {{ $teacher->last_name }}</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-success">Enregistrer</button>
        </form>
    </div>

    <script>
        document.querySelector('[name="term"]').addEventListener('change', function () {
            const semester1Notes = document.getElementById('semester1_notes');
            const semester2Notes = document.getElementById('semester2_notes');
            
            if (this.value === 'First Term') {
                semester1Notes.style.display = 'block';
                semester2Notes.style.display = 'none';
            } else if (this.value === 'Second Term') {
                semester1Notes.style.display = 'none';
                semester2Notes.style.display = 'block';
            }
        });
    </script>
</body>
</html>
