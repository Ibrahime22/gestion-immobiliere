<?php $__env->startSection('title', isset($contract) ? 'Modifier contrat' : 'Nouveau contrat'); ?>
<?php $__env->startSection('page-title', isset($contract) ? 'Modifier le contrat' : 'Nouveau contrat de location'); ?>

<?php $__env->startSection('content'); ?>
<div class="data-card">
    <div class="card-header">
        <i class="bi bi-<?php echo e(isset($contract) ? 'pencil' : 'file-earmark-plus'); ?> me-2"></i>
        <?php echo e(isset($contract) ? 'Modifier ' . $contract->contract_number : 'Créer un nouveau contrat'); ?>

    </div>
    <div class="p-4">
        <form action="<?php echo e(isset($contract) ? route('contracts.update', $contract) : route('contracts.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php if(isset($contract)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Propriété *</label>
                    <select name="property_id" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($property->id); ?>"
                            data-rent="<?php echo e($property->rent_amount); ?>"
                            <?php echo e(old('property_id', $contract->property_id ?? '') == $property->id ? 'selected' : ''); ?>>
                            <?php echo e($property->reference); ?> - <?php echo e($property->title); ?> (<?php echo e($property->city); ?>)
                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Locataire *</label>
                    <select name="tenant_id" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($tenant->id); ?>"
                            <?php echo e(old('tenant_id', $contract->tenant_id ?? '') == $tenant->id ? 'selected' : ''); ?>>
                            <?php echo e($tenant->full_name); ?> - <?php echo e($tenant->email); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Date début *</label>
                    <input type="date" name="start_date" class="form-control" required
                        value="<?php echo e(old('start_date', $contract?->start_date?->format('Y-m-d') ?? '')); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date fin *</label>
                    <input type="date" name="end_date" class="form-control" required
                        value="<?php echo e(old('end_date', $contract?->end_date?->format('Y-m-d') ?? '')); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jour de paiement *</label>
                    <input type="number" name="payment_day" class="form-control" min="1" max="31" required
                        value="<?php echo e(old('payment_day', $contract->payment_day ?? 1)); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Montant loyer ($) *</label>
                    <input type="number" step="0.01" name="rent_amount" id="rentAmount" class="form-control" required
                        value="<?php echo e(old('rent_amount', $contract->rent_amount ?? '')); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Caution ($) *</label>
                    <input type="number" step="0.01" name="deposit_amount" class="form-control" required
                        value="<?php echo e(old('deposit_amount', $contract->deposit_amount ?? '')); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Statut *</label>
                    <select name="status" class="form-select" required>
                        <?php $__currentLoopData = ['actif','en_attente','terminé','résilié']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>" <?php echo e(old('status', $contract->status ?? 'actif') == $s ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst($s)); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Conditions particulières</label>
                    <textarea name="terms" rows="3" class="form-control"><?php echo e(old('terms', $contract->terms ?? '')); ?></textarea>
                </div>
            </div>

            <?php if(!isset($contract)): ?>
            <div class="alert alert-info mt-3 mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Si le statut est "actif", les paiements mensuels seront générés automatiquement pour toute la durée du contrat.
            </div>
            <?php endif; ?>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="<?php echo e(route('contracts.index')); ?>" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-<?php echo e(isset($contract) ? 'check-lg' : 'plus-lg'); ?> me-1"></i>
                    <?php echo e(isset($contract) ? 'Enregistrer' : 'Créer le contrat'); ?>

                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// Auto-remplir le loyer depuis la propriété sélectionnée
document.querySelector('select[name="property_id"]').addEventListener('change', function() {
    const rent = this.options[this.selectedIndex].dataset.rent;
    if (rent) document.getElementById('rentAmount').value = rent;
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/contracts/create.blade.php ENDPATH**/ ?>