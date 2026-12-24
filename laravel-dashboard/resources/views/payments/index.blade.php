@extends('layouts.app')

@section('title', 'Paiements')
@section('page-title', 'Gestion des Paiements')

@section('topbar-actions')
    <a href="{{ route('payments.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Enregistrer un paiement
    </a>
@endsection

@section('content')
<!-- STATS -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="value text-success">{{ number_format($stats['total_payé'],0,',',' ') }} $</div>
                    <div class="label">Total payé</div>
                </div>
                <i class="bi bi-check-circle-fill fs-2 text-success"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="value text-warning">{{ number_format($stats['total_attente'],0,',',' ') }} $</div>
                    <div class="label">En attente</div>
                </div>
                <i class="bi bi-hourglass-split fs-2 text-warning"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="value text-danger">{{ number_format($stats['total_retard'],0,',',' ') }} $</div>
                    <div class="label">En retard</div>
                </div>
                <i class="bi bi-exclamation-triangle-fill fs-2 text-danger"></i>
            </div>
        </div>
    </div>
</div>

<!-- FILTRES -->
<div class="data-card mb-3">
    <div class="p-3">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Tous statuts</option>
                    @foreach(['payé','en_attente','retard','partiel'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="month" name="month" class="form-control" value="{{ request('month') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Filtrer</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary w-100">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<div class="data-card">
    <div class="card-header">{{ $payments->total() }} paiement(s)</div>
    @if($payments->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-cash-stack fs-1 d-block mb-2"></i>
            Aucun paiement trouvé.
        </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Locataire</th>
                    <th>Propriété</th>
                    <th>Échéance</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Date paiement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                <tr class="{{ $payment->is_late ? 'table-danger' : '' }}">
                    <td>{{ $payment->contract->tenant->full_name ?? 'N/A' }}</td>
                    <td>{{ Str::limit($payment->contract->property->title ?? '', 20) }}</td>
                    <td>{{ $payment->due_date->format('d/m/Y') }}</td>
                    <td class="fw-600">{{ number_format($payment->amount,0,',',' ') }} $</td>
                    <td>
                        <span class="badge bg-{{ match($payment->status) {'payé'=>'success','en_attente'=>'warning','retard'=>'danger','partiel'=>'info', default=>'light'} }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td>{{ $payment->paid_date?->format('d/m/Y') ?? '-' }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
