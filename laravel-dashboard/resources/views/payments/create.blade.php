@extends('layouts.app')

@section('title', 'Nouveau paiement')
@section('page-title', 'Enregistrer un paiement')

@section('content')
<div class="data-card">
    <div class="card-header"><i class="bi bi-cash-coin me-2"></i>Nouveau paiement</div>
    <div class="p-4">
        <form action="{{ route('payments.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Contrat *</label>
                    <select name="contract_id" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($contracts as $contract)
                        <option value="{{ $contract->id }}"
                            data-rent="{{ $contract->rent_amount }}"
                            {{ old('contract_id') == $contract->id ? 'selected' : '' }}>
                            {{ $contract->contract_number }} - {{ $contract->tenant->full_name }} ({{ $contract->property->title }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Montant ($) *</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control" required
                        value="{{ old('amount') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date d'échéance *</label>
                    <input type="date" name="due_date" class="form-control" required
                        value="{{ old('due_date') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Statut *</label>
                    <select name="status" class="form-select" required id="statusSelect">
                        @foreach(['en_attente','payé','retard','partiel'] as $s)
                        <option value="{{ $s }}" {{ old('status', 'en_attente') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date de paiement</label>
                    <input type="date" name="paid_date" id="paidDate" class="form-control"
                        value="{{ old('paid_date') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Méthode de paiement</label>
                    <select name="payment_method" class="form-select">
                        <option value="">-- Aucune --</option>
                        @foreach(['virement','chèque','espèces','carte'] as $m)
                        <option value="{{ $m }}" {{ old('payment_method') == $m ? 'selected' : '' }}>{{ ucfirst($m) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer le paiement
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Pré-remplir le montant avec le loyer du contrat sélectionné
document.querySelector('select[name="contract_id"]').addEventListener('change', function() {
    const rent = this.options[this.selectedIndex].dataset.rent;
    if (rent) document.getElementById('amount').value = rent;
});

// Pré-remplir la date de paiement avec aujourd'hui si statut = payé
document.getElementById('statusSelect').addEventListener('change', function() {
    if (this.value === 'payé' && !document.getElementById('paidDate').value) {
        document.getElementById('paidDate').value = new Date().toISOString().split('T')[0];
    }
});
</script>
@endsection
