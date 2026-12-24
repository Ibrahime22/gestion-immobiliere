@extends('layouts.app')

@section('title', isset($tenant) ? 'Modifier locataire' : 'Nouveau locataire')
@section('page-title', isset($tenant) ? 'Modifier le locataire' : 'Nouveau locataire')

@section('content')
<div class="data-card">
    <div class="card-header">
        <i class="bi bi-{{ isset($tenant) ? 'pencil' : 'person-plus' }} me-2"></i>
        {{ isset($tenant) ? 'Modifier ' . $tenant->full_name : 'Ajouter un locataire' }}
    </div>
    <div class="p-4">
        <form action="{{ isset($tenant) ? route('tenants.update', $tenant) : route('tenants.store') }}" method="POST">
            @csrf
            @if(isset($tenant)) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Prénom *</label>
                    <input type="text" name="first_name" class="form-control" required
                        value="{{ old('first_name', $tenant->first_name ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nom *</label>
                    <input type="text" name="last_name" class="form-control" required
                        value="{{ old('last_name', $tenant->last_name ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required
                        value="{{ old('email', $tenant->email ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Téléphone *</label>
                    <input type="text" name="phone" class="form-control" required
                        value="{{ old('phone', $tenant->phone ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">CIN / N° identité</label>
                    <input type="text" name="cin" class="form-control"
                        value="{{ old('cin', $tenant->cin ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="birth_date" class="form-control"
                        value="{{ old('birth_date', $tenant->birth_date?->format('Y-m-d') ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Profession</label>
                    <input type="text" name="profession" class="form-control"
                        value="{{ old('profession', $tenant->profession ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Adresse</label>
                    <input type="text" name="address" class="form-control"
                        value="{{ old('address', $tenant->address ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Revenu mensuel ($)</label>
                    <input type="number" step="0.01" name="monthly_income" class="form-control"
                        value="{{ old('monthly_income', $tenant->monthly_income ?? '') }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="3" class="form-control">{{ old('notes', $tenant->notes ?? '') }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('tenants.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-{{ isset($tenant) ? 'check-lg' : 'plus-lg' }} me-1"></i>
                    {{ isset($tenant) ? 'Enregistrer' : 'Ajouter le locataire' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
