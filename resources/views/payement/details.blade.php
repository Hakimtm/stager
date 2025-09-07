<style>
    .page-wrapper {
        display: flex;
        justify-content: center;
        align-items: start;
        min-height: 100vh;
        background-color: #f8f9fa;
        padding-top: 40px;
    }

    .custom-card {
        width: 100%;
        max-width: 750px;
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        background-color: #ffffff;
    }

    .card-header-custom {
        background: linear-gradient(90deg, #007bff, #00bfff);
        color: white;
        padding: 1rem 1.5rem;
        font-weight: bold;
        font-size: 1.25rem;
        text-align: center;
    }
    table{
        text-align: center;
        margin: auto;
        border: 2px solid white;
        width: 100%;

    }
    .table-custom thead {
        background-color: #007bff;
        color: white;
        text-align: center;
    }

    .table-custom tbody td {
        text-align: center;
    }

    .table-custom tbody tr:hover {
        background-color: #f0f8ff;
    }

    .btn-pay {
        background-color: #28a745;
        color: white;
        border: none;
        font-weight: 500;
    }

    .btn-pay:hover {
        background-color: #218838;
        color: white;
    }

    .back-btn {
        background-color: #6c757d;
        color: white;
    }

    .back-btn:hover {
        background-color: #5a6268;
    }

    .emoji {
        font-size: 1.5rem;
        margin-right: 8px;
    }
</style>

<div class="page-wrapper">
    <div class="card custom-card">
        <div class="card-header card-header-custom">
            <span class="emoji">📅</span> Détails des mois impayés – <h1>{{ $child->child_name }} {{ $child->child_surname }}</h1>
        </div>

        <div class="card-body p-4">
            @if($unpaidMonths->isEmpty())
                <div class="alert alert-success text-center">
                    ✅ Tous les mois ont été payés.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-custom">
                        <thead>
                            <tr>
                                <th>📆 Mois</th>
                                <th>💰 Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($unpaidMonths as $mois)
                                <tr>
                                    <td>{{ ($mois->Month) }}</td>
                                    <td>
                                        <form action="{{ route('payer.mois.unique', $mois->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-pay">
                                                ✅ Payer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="text-center mt-4">
                <a href="{{ route('CountunPaid') }}" class="btn back-btn">
                    ⬅️ Retour
                </a>
            </div>
        </div>
    </div>
</div>
