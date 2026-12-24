<?php $__env->startSection('title', 'Paiements'); ?>
<?php $__env->startSection('page-title', 'Gestion des Paiements'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('payments.create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Enregistrer un paiement
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- STATS -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="value text-success"><?php echo e(number_format($stats['total_payé'],0,',',' ')); ?> $</div>
                    <div class="label">Total payé</div>
                </div>
                <i class="bi bi-check-circle-fill fs-2 text-success"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="value text-warning"><?php echo e(number_format($stats['total_attente'],0,',',' ')); ?> $</div>
                    <div class="label">En attente</div>
                </div>
                <i class="bi bi-hourglass-split fs-2 text-warning"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="value text-danger"><?php echo e(number_format($stats['total_retard'],0,',',' ')); ?> $</div>
                    <div class="label">En retard</div>
                </div>
                <i class="bi bi-exclamation-triangle-fill fs-2 text-danger"></i>
            </div>
        </div>
    </div>
</div>

<!-- FILTRES -->
<div class="data-card mb-3">
    <div class="p-3">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Tous statuts</option>
                    <?php $__currentLoopData = ['payé','en_attente','retard','partiel']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php echo e(request('status') == $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <input type="month" name="month" class="form-control" value="<?php echo e(request('month')); ?>">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Filtrer</button>
            </div>
            <div class="col-md-2">
                <a href="<?php echo e(route('payments.index')); ?>" class="btn btn-outline-secondary w-100">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<div class="data-card">
    <div class="card-header"><?php echo e($payments->total()); ?> paiement(s)</div>
    <?php if($payments->isEmpty()): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-cash-stack fs-1 d-block mb-2"></i>
            Aucun paiement trouvé.
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Locataire</th>
                    <th>Propriété</th>
                    <th>Échéance</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Date paiement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="<?php echo e($payment->is_late ? 'table-danger' : ''); ?>">
                    <td><?php echo e($payment->contract->tenant->full_name ?? 'N/A'); ?></td>
                    <td><?php echo e(Str::limit($payment->contract->property->title ?? '', 20)); ?></td>
                    <td><?php echo e($payment->due_date->format('d/m/Y')); ?></td>
                    <td class="fw-600"><?php echo e(number_format($payment->amount,0,',',' ')); ?> $</td>
                    <td>
                        <span class="badge bg-<?php echo e(match($payment->status) {'payé'=>'success','en_attente'=>'warning','retard'=>'danger','partiel'=>'info', default=>'light'}); ?>">
                            <?php echo e(ucfirst($payment->status)); ?>

                        </span>
                    </td>
                    <td><?php echo e($payment->paid_date?->format('d/m/Y') ?? '-'); ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?php echo e(route('payments.edit', $payment)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="<?php echo e(route('payments.destroy', $payment)); ?>" method="POST" onsubmit="return confirm('Supprimer ?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top"><?php echo e($payments->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/payments/index.blade.php ENDPATH**/ ?>