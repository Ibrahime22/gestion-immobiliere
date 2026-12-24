@extends('layouts.app')

@section('title', $contract->contract_number)
@section('page-title', 'Détail Contrat')

@section('topbar-actions')
    <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil me-1"></i>Modifier</a>
    <a href="{{ route('contracts.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="data-card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><code class="fs-6">{{ $contract->contract_number }}</code></span>
                <span class="badge bg-{{ match($contract->status) {'actif'=>'success','terminé'=>'secondary','résilié'=>'danger','en_attente'=>'warning', default=>'light'} }} fs-6">
                    {{ ucfirst($contract->status) }}
                </span>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="text-muted small">PROPRIÉTÉ</h6>
                        <p class="mb-0 fw-600">{{ $contract->property->title }}</p>
                        <small class="text-muted">{{ $contract->property->full_address }}</small>
                        <div class="mt-2">
                            <a href="{{ route('properties.show', $contract->property) }}" class="btn btn-sm btn-outline-primary">Voir le bien</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted small">LOCATAIRE</h6>
                        <p class="mb-0 fw-600">{{ $contract->tenant->full_name }}</p>
                        <small class="text-muted">{{ $contract->tenant->email }} - {{ $contract->tenant->phone }}</small>
                        <div class="mt-2">
                            <a href="{{ route('tenants.show', $contract->tenant) }}" class="btn btn-sm btn-outline-primary">Voir le profil</a>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row text-center g-2">
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <div class="text-muted small">Début</div>
                            <strong>{{ $contract->start_date->format('d/m/Y') }}</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <div class="text-muted small">Fin</div>
                            <strong>{{ $contract->end_date->format('d/m/Y') }}</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <div class="text-muted small">Loyer</div>
                            <strong>{{ number_format($contract->rent_amount,0,',',' ') }} $</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <div class="text-muted small">Caution</div>
                            <strong>{{ number_format($contract->deposit_amount,0,',',' ') }} $</strong>
                        </div>
                    </div>
                </div>

                @if($contract->terms)
                <hr>
                <h6 class="text-muted small">CONDITIONS PARTICULIÈRES</h6>
                <p>{{ $contract->terms }}</p>
                @endif
            </div>
        </div>

        <!-- Paiements -->
        <div class="data-card">
            <div class="card-header"><i class="bi bi-cash-stack me-2"></i>Échéancier de paiement</div>
            @if($contract->payments->isEmpty())
                <div class="text-center text-muted py-4">Aucun paiement programmé</div>
            @else
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Échéance</th><th>Montant</th><th>Statut</th><th>Date paiement</th></tr></thead>
                    <tbody>
                        @foreach($contract->payments->sortBy('due_date') as $payment)
                        <tr>
                            <td>{{ $payment->due_date->format('d/m/Y') }}</td>
                            <td class="fw-600">{{ number_format($payment->amount,0,',',' ') }} $</td>
                            <td>
                                <span class="badge bg-{{ match($payment->status) {'payé'=>'success','en_attente'=>'warning','retard'=>'danger','partiel'=>'info', default=>'light'} }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>{{ $payment->paid_date?->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="data-card">
            <div class="card-header"><i class="bi bi-gear me-2"></i>Actions</div>
            <div class="p-3 d-flex flex-column gap-2">
                <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                @if($contract->status === 'actif')
                <form action="{{ route('contracts.terminate', $contract) }}" method="POST" onsubmit="return confirm('Résilier ce contrat ?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline-warning w-100">
                        <i class="bi bi-x-circle me-1"></i>Résilier le contrat
                    </button>
                </form>
                @endif
                <form action="{{ route('contracts.destroy', $contract) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce contrat ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-1"></i>Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
