@extends('layouts.app')

@section('title', 'Contrats')
@section('page-title', 'Gestion des Contrats')

@section('topbar-actions')
    <a href="{{ route('contracts.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nouveau contrat
    </a>
@endsection

@section('content')
<div class="data-card mb-3">
    <div class="p-3">
        <form method="GET" class="row g-2">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="N° contrat, locataire, propriété..."
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Tous statuts</option>
                    @foreach(['actif','terminé','résilié','en_attente'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Filtrer</button>
            </div>
        </form>
    </div>
</div>

<div class="data-card">
    <div class="card-header">{{ $contracts->total() }} contrat(s)</div>
    @if($contracts->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-file-earmark-text fs-1 d-block mb-2"></i>
            Aucun contrat enregistré.
        </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>N° Contrat</th>
                    <th>Propriété</th>
                    <th>Locataire</th>
                    <th>Période</th>
                    <th>Loyer</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contracts as $contract)
                <tr>
                    <td><code class="text-primary">{{ $contract->contract_number }}</code></td>
                    <td>{{ $contract->property ? Str::limit($contract->property->title, 25) : 'Propriété supprimée' }}</td>
                    <td>{{ $contract->tenant ? $contract->tenant->full_name : 'Locataire supprimé' }}</td>
                    <td class="small">{{ $contract->start_date->format('d/m/Y') }} → {{ $contract->end_date->format('d/m/Y') }}</td>
                    <td class="fw-600">{{ number_format($contract->rent_amount,0,',',' ') }} $</td>
                    <td>
                        <span class="badge bg-{{ match($contract->status) {'actif'=>'success','terminé'=>'secondary','résilié'=>'danger','en_attente'=>'warning', default=>'light'} }}">
                            {{ ucfirst($contract->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('contracts.show', $contract) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            @if($contract->status === 'actif')
                            <form action="{{ route('contracts.terminate', $contract) }}" method="POST" onsubmit="return confirm('Résilier ce contrat ?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-warning"><i class="bi bi-x-circle"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top">{{ $contracts->links() }}</div>
    @endif
</div>
@endsection
