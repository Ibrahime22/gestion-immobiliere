@extends('layouts.app')

@section('title', $property->title)
@section('page-title', 'Détail Propriété')

@section('topbar-actions')
    <a href="{{ route('properties.edit', $property) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-pencil me-1"></i>Modifier
    </a>
    <a href="{{ route('properties.index') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
@endsection

@section('content')
<div class="row g-3">
    <!-- COLONNE PRINCIPALE -->
    <div class="col-lg-8">
        <div class="data-card mb-3">
            <div style="height:240px;background:linear-gradient(135deg,#1a3c5e,#2d6a9f);border-radius:12px 12px 0 0;position:relative;overflow:hidden">
                @if($property->image)
                    <img src="{{ asset('storage/'.$property->image) }}" class="w-100 h-100" style="object-fit:cover">
                @else
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <i class="bi bi-building text-white" style="font-size:5rem;opacity:0.3"></i>
                    </div>
                @endif
                <div style="position:absolute;top:15px;left:15px">
                    <span class="badge bg-dark bg-opacity-75 fs-6">{{ ucfirst($property->type) }}</span>
                </div>
                <div style="position:absolute;top:15px;right:15px">
                    <span class="badge badge-{{ $property->status === 'loué' ? 'loue' : $property->status }} fs-6">
                        {{ ucfirst($property->status) }}
                    </span>
                </div>
            </div>
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <code class="text-primary">{{ $property->reference }}</code>
                        <h3 class="mt-1 mb-0">{{ $property->title }}</h3>
                        <p class="text-muted mb-0"><i class="bi bi-geo-alt"></i> {{ $property->full_address }}</p>
                    </div>
                    <div class="text-end">
                        <div class="fs-3 fw-700 text-primary">{{ number_format($property->rent_amount,0,',',' ') }} $</div>
                        <small class="text-muted">par mois</small>
                    </div>
                </div>

                @if($property->description)
                <hr>
                <p>{{ $property->description }}</p>
                @endif

                <hr>

                <!-- Caractéristiques -->
                <div class="row text-center g-2">
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <i class="bi bi-arrows-angle-expand fs-4 text-primary"></i>
                            <div class="fw-600 mt-1">{{ $property->surface }} m²</div>
                            <small class="text-muted">Surface</small>
                        </div>
                    </div>
                    @if($property->rooms)
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <i class="bi bi-door-open fs-4 text-primary"></i>
                            <div class="fw-600 mt-1">{{ $property->rooms }}</div>
                            <small class="text-muted">Pièces</small>
                        </div>
                    </div>
                    @endif
                    @if($property->bedrooms)
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <i class="bi bi-moon-stars fs-4 text-primary"></i>
                            <div class="fw-600 mt-1">{{ $property->bedrooms }}</div>
                            <small class="text-muted">Chambres</small>
                        </div>
                    </div>
                    @endif
                    @if($property->bathrooms)
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <i class="bi bi-droplet fs-4 text-primary"></i>
                            <div class="fw-600 mt-1">{{ $property->bathrooms }}</div>
                            <small class="text-muted">SDB</small>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Équipements -->
                <div class="mt-3 d-flex gap-2">
                    <span class="badge {{ $property->has_parking ? 'bg-success' : 'bg-light text-muted' }}">
                        <i class="bi bi-p-circle"></i> Parking
                    </span>
                    <span class="badge {{ $property->has_elevator ? 'bg-success' : 'bg-light text-muted' }}">
                        <i class="bi bi-arrow-up-square"></i> Ascenseur
                    </span>
                    <span class="badge {{ $property->is_furnished ? 'bg-success' : 'bg-light text-muted' }}">
                        <i class="bi bi-house-door"></i> Meublé
                    </span>
                </div>
            </div>
        </div>

        <!-- HISTORIQUE CONTRATS -->
        <div class="data-card">
            <div class="card-header">
                <i class="bi bi-file-earmark-text me-2"></i>Historique des contrats
            </div>
            @if($property->contracts->isEmpty())
                <div class="text-center text-muted py-4">Aucun contrat pour cette propriété</div>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>N° Contrat</th><th>Locataire</th><th>Période</th><th>Loyer</th><th>Statut</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach($property->contracts as $contract)
                            <tr>
                                <td><code>{{ $contract->contract_number }}</code></td>
                                <td>{{ $contract->tenant->full_name }}</td>
                                <td>{{ $contract->start_date->format('d/m/Y') }} - {{ $contract->end_date->format('d/m/Y') }}</td>
                                <td>{{ number_format($contract->rent_amount,0,',',' ') }} $</td>
                                <td><span class="badge bg-{{ $contract->status === 'actif' ? 'success' : 'secondary' }}">{{ ucfirst($contract->status) }}</span></td>
                                <td><a href="{{ route('contracts.show', $contract) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- SIDEBAR -->
    <div class="col-lg-4">
        <!-- Locataire actuel -->
        <div class="data-card mb-3">
            <div class="card-header"><i class="bi bi-person me-2"></i>Locataire actuel</div>
            <div class="p-3">
                @if($property->activeContract)
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:48px;height:48px;border-radius:50%;background:#1a3c5e;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700">
                            {{ strtoupper(substr($property->activeContract->tenant->first_name,0,1)) }}
                        </div>
                        <div>
                            <div class="fw-600">{{ $property->activeContract->tenant->full_name }}</div>
                            <small class="text-muted">{{ $property->activeContract->tenant->phone }}</small>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Contrat</span>
                        <span>{{ $property->activeContract->contract_number }}</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Fin de bail</span>
                        <span>{{ $property->activeContract->end_date->format('d/m/Y') }}</span>
                    </div>
                    <a href="{{ route('tenants.show', $property->activeContract->tenant) }}" class="btn btn-sm btn-outline-primary w-100 mt-2">
                        Voir le profil
                    </a>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                        Aucun locataire actif
                    </div>
                    <a href="{{ route('contracts.create') }}" class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-plus-lg me-1"></i>Créer un contrat
                    </a>
                @endif
            </div>
        </div>

        <!-- Propriétaire -->
        <div class="data-card mb-3">
            <div class="card-header"><i class="bi bi-shield-check me-2"></i>Gestionnaire</div>
            <div class="p-3">
                <div class="fw-600">{{ $property->owner->name ?? 'N/A' }}</div>
                <small class="text-muted">{{ $property->owner->email ?? '' }}</small>
            </div>
        </div>

        <!-- Actions -->
        <div class="data-card">
            <div class="card-header"><i class="bi bi-gear me-2"></i>Actions</div>
            <div class="p-3 d-flex flex-column gap-2">
                <a href="{{ route('properties.edit', $property) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <form action="{{ route('properties.destroy', $property) }}" method="POST"
                      onsubmit="return confirm('Supprimer définitivement cette propriété ?')">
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
