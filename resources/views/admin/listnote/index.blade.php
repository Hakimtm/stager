<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade List</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .printable, .printable * {
                visibility: visible;
            }
            .printable {
                position: absolute;
                left: 0;
                top: 0;
                padding: 20px;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }

        .report-title {
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .signature {
            margin-top: 50px;
            text-align: right;
        }

        .signature p {
            margin-bottom: 0;
        }

        .student-info {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Grade List</h2>

    <!-- فلتر البحث -->
    <form action="{{ route('filterlistNote') }}" method="get" class="mb-4 no-print">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="filterchild">Child Name</label>
                <input type="text" name="filterchild" id="filterchild" class="form-control"
                       placeholder="e.g. Ahmed" value="{{ request('filterchild') }}">
            </div>
            <div class="form-group col-md-6">
                <button type="submit" class="btn btn-primary mt-4">Search</button>
                <a href="{{ route('listnote') }}" class="btn btn-secondary mt-4 ml-2">Reset</a>
                <button type="button" class="btn btn-success mt-4 ml-2" onclick="window.print()">Print Result</button>
            </div>
        </div>
    </form>

    <!-- رسالة نجاح -->
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- عرض نتيجة التلميذ أو كل البيانات -->
    <div class="printable">
        @if(request('filterchild') && $listnotechilds->count())
            @php
                $student = $listnotechilds->first()->child;
                $year = $listnotechilds->first()->year ?? '-';
            @endphp

            <div class="report-title">
                <h3>Student Report Card</h3>
            </div>

            <div class="student-info">
                <p><strong>Registration_number:</strong> {{ $student->registration_number ?? '-' }}</p>
                <p><strong>Full Name:</strong> {{ $student->child_name ?? '-' }} {{ $student->child_surname ?? '-' }}</p>
                <p><strong>Academic Year:</strong> {{ $year }}</p>
            </div>

            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>Subject</th>
                        <th>Grade</th>
                        <th>Term</th>
                        <th>Teacher</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($listnotechilds as $note)
                        <tr>
                            <td>{{ $note->subject->subject ?? '-' }}</td>
                            <td>{{ $note->note }}</td>
                            <td>{{ $note->period }}</td>
                            <td>{{ $note->teacher->first_name ?? '-' }} {{ $note->teacher->last_name ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="signature">
                <p><strong>Date:</strong> {{ now()->format('d/m/Y') }}</p>
                <p><strong>Signature:</strong> _________________________</p>
            </div>

        @elseif(request('filterchild'))
            <div class="alert alert-warning">
                No results found for "{{ request('filterchild') }}".
            </div>
        @else
            <!-- إذا لم يتم تطبيق الفلتر -->
            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>registration_number</th>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Grade</th>
                        <th>Term</th>
                        <th>Year</th>
                        <th>Teacher</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($listnotechilds as $listnotechild)
                        <tr>
                            <td>{{ $listnotechild->child->registration_number ?? '-' }}</td>
                            <td>{{ $listnotechild->child->child_name ?? '-' }} {{ $listnotechild->child->child_surname ?? '-' }}</td>
                            <td>{{ $listnotechild->subject->subject ?? '-' }}</td>
                            <td>{{ $listnotechild->note }}</td>
                            <td>{{ $listnotechild->period }}</td>
                            <td>{{ $listnotechild->year }}</td>
                            <td>
                                {{ $listnotechild->teacher->first_name ?? '-' }}
                                {{ $listnotechild->teacher->last_name ?? '' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
</body>
</html>
