@extends('layouts.app')

@section('title', $tenant->full_name)
@section('page-title', 'Profil Locataire')

@section('topbar-actions')
    <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil me-1"></i>Modifier</a>
    <a href="{{ route('tenants.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="data-card">
            <div class="p-4 text-center">
                <div style="width:80px;height:80px;border-radius:50%;background:#1a3c5e;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.8rem;margin:0 auto 12px">
                    {{ strtoupper(substr($tenant->first_name,0,1)) }}{{ strtoupper(substr($tenant->last_name,0,1)) }}
                </div>
                <h4 class="mb-0">{{ $tenant->full_name }}</h4>
                <p class="text-muted">{{ $tenant->profession ?? 'Profession non renseignée' }}</p>

                <hr>
                <div class="text-start">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-envelope me-2"></i>Email</span>
                        <span>{{ $tenant->email }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-telephone me-2"></i>Téléphone</span>
                        <span>{{ $tenant->phone }}</span>
                    </div>
                    @if($tenant->cin)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-card-text me-2"></i>CIN</span>
                        <span>{{ $tenant->cin }}</span>
                    </div>
                    @endif
                    @if($tenant->birth_date)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-cake2 me-2"></i>Naissance</span>
                        <span>{{ $tenant->birth_date->format('d/m/Y') }}</span>
                    </div>
                    @endif
                    @if($tenant->monthly_income)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-cash me-2"></i>Revenu mensuel</span>
                        <span>{{ number_format($tenant->monthly_income,0,',',' ') }} $</span>
                    </div>
                    @endif
                    @if($tenant->address)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-geo-alt me-2"></i>Adresse</span>
                        <span class="text-end">{{ $tenant->address }}</span>
                    </div>
                    @endif
                </div>

                @if($tenant->notes)
                <hr>
                <div class="text-start">
                    <small class="text-muted fw-600 d-block mb-1">NOTES</small>
                    <p class="small">{{ $tenant->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="data-card mb-3">
            <div class="card-header"><i class="bi bi-house me-2"></i>Logement actuel</div>
            <div class="p-3">
                @if($tenant->activeContract)
                    @php $contract = $tenant->activeContract; @endphp
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">{{ $contract->property->title }}</h6>
                            <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ $contract->property->full_address }}</small>
                        </div>
                        <a href="{{ route('properties.show', $contract->property) }}" class="btn btn-sm btn-outline-primary">Voir le bien</a>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="text-muted small">Contrat</div>
                            <code>{{ $contract->contract_number }}</code>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Loyer</div>
                            <strong>{{ number_format($contract->rent_amount,0,',',' ') }} $</strong>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Fin de bail</div>
                            <strong>{{ $contract->end_date->format('d/m/Y') }}</strong>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="bi bi-house-x fs-1 d-block mb-2"></i>
                        Aucun logement actuel
                    </div>
                @endif
            </div>
        </div>

        <div class="data-card">
            <div class="card-header"><i class="bi bi-clock-history me-2"></i>Historique des contrats</div>
            @if($tenant->contracts->isEmpty())
                <div class="text-center text-muted py-4">Aucun contrat</div>
            @else
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>N° Contrat</th><th>Propriété</th><th>Période</th><th>Statut</th></tr></thead>
                    <tbody>
                        @foreach($tenant->contracts as $contract)
                        <tr>
                            <td><code>{{ $contract->contract_number }}</code></td>
                            <td>{{ $contract->property->title }}</td>
                            <td>{{ $contract->start_date->format('d/m/Y') }} - {{ $contract->end_date->format('d/m/Y') }}</td>
                            <td><span class="badge bg-{{ $contract->status === 'actif' ? 'success' : 'secondary' }}">{{ ucfirst($contract->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
