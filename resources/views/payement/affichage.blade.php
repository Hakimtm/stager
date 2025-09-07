<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <header>
  </header>
<button><a href="{{ route('CountunPaid') }}">Count Unpaid</a></button>

  <h2>تتبع الأداء الشهري</h2>
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="GET" action="{{ route('payments.affichage') }}">
    <label>اختار الشهر:</label>
    <input type="text" name="month" value="{{ $selectedMonth }}">
    <button type="submit">🔍 عرض</button>
</form>

@php
    $paidCount = $children->where('status', 'paid')->count();
    $unpaidCount = $children->where('status', 'unpaid')->count();
@endphp

<div>
    <p>✅ مدفوعين: {{ $paidCount }}</p>
    <p>❌ غير مدفوعين: {{ $unpaidCount }}</p>
</div>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>اسم الطفل</th>
            <th>الشهر</th>
            <th>الحالة</th>
            <th>الإجراء</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($children as $child)
            <tr>
                <td>{{ $child->child_name }}</td>
                <td>{{ $child->Month }}</td>
                <td>{{ $child->status == 'paid' ? 'paid' : 'unpaid ' }}</td>
                <td>
                    @if ($child->status == 'unpaid')
                        <form action="{{ route('payment.markAsPaid', $child->id) }}" method="POST">
                            @csrf
                            <button type="submit">💰 خلصني</button>
                        </form>
                    @else
                        <span>✔️ تم الدفع</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
<h1>❌ غير مدفوعين: {{ $unpaidCount }}</h1>


</table>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const currentMonth = new Date().toISOString().slice(0, 7); // YYYY-MM
        const lastGeneratedMonth = localStorage.getItem('lastGeneratedMonth');

        if (lastGeneratedMonth !== currentMonth) {
            fetch('/generate-monthly-payments', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                console.log('Payments generated:', data.message);
                localStorage.setItem('lastGeneratedMonth', currentMonth);
            })
            .catch(error => {
                console.error('Error generating monthly payments:', error);
            });
        }
    });
</script>



  <footer>
  </footer>
</body>
</html>