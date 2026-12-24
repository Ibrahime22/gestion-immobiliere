<?php $__env->startSection('title', 'Nouveau paiement'); ?>
<?php $__env->startSection('page-title', 'Enregistrer un paiement'); ?>

<?php $__env->startSection('content'); ?>
<div class="data-card">
    <div class="card-header"><i class="bi bi-cash-coin me-2"></i>Nouveau paiement</div>
    <div class="p-4">
        <form action="<?php echo e(route('payments.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Contrat *</label>
                    <select name="contract_id" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php $__currentLoopData = $contracts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contract): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($contract->id); ?>"
                            data-rent="<?php echo e($contract->rent_amount); ?>"
                            <?php echo e(old('contract_id') == $contract->id ? 'selected' : ''); ?>>
                            <?php echo e($contract->contract_number); ?> - <?php echo e($contract->tenant->full_name); ?> (<?php echo e($contract->property->title); ?>)
                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Montant ($) *</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control" required
                        value="<?php echo e(old('amount')); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date d'échéance *</label>
                    <input type="date" name="due_date" class="form-control" required
                        value="<?php echo e(old('due_date')); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Statut *</label>
                    <select name="status" class="form-select" required id="statusSelect">
                        <?php $__currentLoopData = ['en_attente','payé','retard','partiel']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>" <?php echo e(old('status', 'en_attente') == $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date de paiement</label>
                    <input type="date" name="paid_date" id="paidDate" class="form-control"
                        value="<?php echo e(old('paid_date')); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Méthode de paiement</label>
                    <select name="payment_method" class="form-select">
                        <option value="">-- Aucune --</option>
                        <?php $__currentLoopData = ['virement','chèque','espèces','carte']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($m); ?>" <?php echo e(old('payment_method') == $m ? 'selected' : ''); ?>><?php echo e(ucfirst($m)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="2" class="form-control"><?php echo e(old('notes')); ?></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="<?php echo e(route('payments.index')); ?>" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer le paiement
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/payments/create.blade.php ENDPATH**/ ?>