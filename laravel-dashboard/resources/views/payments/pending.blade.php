@extends('layouts.app')

@section('title', 'Paiements en attente')
@section('page-title', 'Paiements en attente / en retard')

@section('topbar-actions')
    <a href="{{ route('payments.index') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Tous les paiements
    </a>
@endsection

@section('content')
<div class="data-card">
    <div class="card-header">{{ $payments->total() }} paiement(s) à traiter</div>
    @if($payments->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-check-circle fs-1 d-block mb-2 text-success"></i>
            Tous les paiements sont à jour !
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
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                <tr class="{{ $payment->is_late ? 'table-danger' : '' }}">
                    <td>{{ $payment->contract->tenant->full_name ?? 'N/A' }}</td>
                    <td>{{ Str::limit($payment->contract->property->title ?? '', 20) }}</td>
                    <td>
                        {{ $payment->due_date->format('d/m/Y') }}
                        @if($payment->due_date->isPast())
                            <span class="badge bg-danger ms-1">{{ $payment->due_date->diffForHumans() }}</span>
                        @endif
                    </td>
                    <td class="fw-600">{{ number_format($payment->amount,0,',',' ') }} $</td>
                    <td>
                        <span class="badge bg-{{ match($payment->status) {'en_attente'=>'warning','retard'=>'danger', default=>'light'} }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-check2"></i> Marquer payé
                        </a>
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
