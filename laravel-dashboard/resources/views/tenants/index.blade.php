@extends('layouts.app')

@section('title', 'Locataires')
@section('page-title', 'Gestion des Locataires')

@section('topbar-actions')
    <a href="{{ route('tenants.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nouveau locataire
    </a>
@endsection

@section('content')
<div class="data-card mb-3">
    <div class="p-3">
        <form method="GET">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Rechercher par nom, email, téléphone..."
                    value="{{ request('search') }}">
                <button class="btn btn-primary">Rechercher</button>
            </div>
        </form>
    </div>
</div>

<div class="data-card">
    <div class="card-header">{{ $tenants->total() }} locataire(s)</div>

    @if($tenants->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-people fs-1 d-block mb-2"></i>
            Aucun locataire enregistré.
            <a href="{{ route('tenants.create') }}" class="btn btn-primary mt-2 d-block mx-auto" style="width:fit-content">
                <i class="bi bi-plus me-1"></i>Ajouter un locataire
            </a>
        </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Locataire</th>
                    <th>Contact</th>
                    <th>Profession</th>
                    <th>Propriété actuelle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tenants as $tenant)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:36px;height:36px;border-radius:50%;background:#1a3c5e;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.85rem">
                                {{ strtoupper(substr($tenant->first_name,0,1)) }}{{ strtoupper(substr($tenant->last_name,0,1)) }}
                            </div>
                            <div class="fw-500">{{ $tenant->full_name }}</div>
                        </div>
                    </td>
                    <td>
                        <div>{{ $tenant->email }}</div>
                        <small class="text-muted">{{ $tenant->phone }}</small>
                    </td>
                    <td>{{ $tenant->profession ?? '-' }}</td>
                    <td>
                        @if($tenant->activeContract)
                            <span class="badge bg-primary">{{ Str::limit($tenant->activeContract->property->title ?? '', 20) }}</span>
                        @else
                            <span class="text-muted small">Aucune</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('tenants.show', $tenant) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('tenants.destroy', $tenant) }}" method="POST" onsubmit="return confirm('Supprimer ce locataire ?')">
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
    <div class="p-3 border-top">{{ $tenants->links() }}</div>
    @endif
</div>
@endsection
