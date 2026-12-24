@extends('layouts.app')

@section('title', 'Modifier paiement')
@section('page-title', 'Modifier le paiement')

@section('content')
<div class="data-card">
    <div class="card-header"><i class="bi bi-pencil me-2"></i>Modifier le paiement</div>
    <div class="p-4">

        <div class="alert alert-light border mb-4">
            <div class="row text-center">
                <div class="col-6">
                    <small class="text-muted d-block">Locataire</small>
                    <strong>{{ $payment->contract->tenant->full_name ?? 'N/A' }}</strong>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">Propriété</small>
                    <strong>{{ $payment->contract->property->title ?? 'N/A' }}</strong>
                </div>
            </div>
        </div>

        <form action="{{ route('payments.update', $payment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Montant ($) *</label>
                    <input type="number" step="0.01" name="amount" class="form-control" required
                        value="{{ old('amount', $payment->amount) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date d'échéance *</label>
                    <input type="date" name="due_date" class="form-control" required
                        value="{{ old('due_date', $payment->due_date->format('Y-m-d')) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Statut *</label>
                    <select name="status" class="form-select" required id="statusSelect">
                        @foreach(['en_attente','payé','retard','partiel'] as $s)
                        <option value="{{ $s }}" {{ old('status', $payment->status) == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date de paiement</label>
                    <input type="date" name="paid_date" id="paidDate" class="form-control"
                        value="{{ old('paid_date', $payment->paid_date?->format('Y-m-d')) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Méthode de paiement</label>
                    <select name="payment_method" class="form-select">
                        <option value="">-- Aucune --</option>
                        @foreach(['virement','chèque','espèces','carte'] as $m)
                        <option value="{{ $m }}" {{ old('payment_method', $payment->payment_method) == $m ? 'selected' : '' }}>{{ ucfirst($m) }}</option>
                        @endforeach
                    </select>
                </div>

                @if($payment->receipt_number)
                <div class="col-md-6">
                    <label class="form-label">N° Reçu</label>
                    <input type="text" class="form-control" value="{{ $payment->receipt_number }}" disabled>
                </div>
                @endif

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes', $payment->notes) }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('statusSelect').addEventListener('change', function() {
    if (this.value === 'payé' && !document.getElementById('paidDate').value) {
        document.getElementById('paidDate').value = new Date().toISOString().split('T')[0];
    }
});
</script>
@endsection
