<?php $__env->startSection('title', $contract->contract_number); ?>
<?php $__env->startSection('page-title', 'Détail Contrat'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('contracts.edit', $contract)); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil me-1"></i>Modifier</a>
    <a href="<?php echo e(route('contracts.index')); ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="data-card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><code class="fs-6"><?php echo e($contract->contract_number); ?></code></span>
                <span class="badge bg-<?php echo e(match($contract->status) {'actif'=>'success','terminé'=>'secondary','résilié'=>'danger','en_attente'=>'warning', default=>'light'}); ?> fs-6">
                    <?php echo e(ucfirst($contract->status)); ?>

                </span>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="text-muted small">PROPRIÉTÉ</h6>
                        <p class="mb-0 fw-600"><?php echo e($contract->property->title); ?></p>
                        <small class="text-muted"><?php echo e($contract->property->full_address); ?></small>
                        <div class="mt-2">
                            <a href="<?php echo e(route('properties.show', $contract->property)); ?>" class="btn btn-sm btn-outline-primary">Voir le bien</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted small">LOCATAIRE</h6>
                        <p class="mb-0 fw-600"><?php echo e($contract->tenant->full_name); ?></p>
                        <small class="text-muted"><?php echo e($contract->tenant->email); ?> - <?php echo e($contract->tenant->phone); ?></small>
                        <div class="mt-2">
                            <a href="<?php echo e(route('tenants.show', $contract->tenant)); ?>" class="btn btn-sm btn-outline-primary">Voir le profil</a>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row text-center g-2">
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <div class="text-muted small">Début</div>
                            <strong><?php echo e($contract->start_date->format('d/m/Y')); ?></strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <div class="text-muted small">Fin</div>
                            <strong><?php echo e($contract->end_date->format('d/m/Y')); ?></strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <div class="text-muted small">Loyer</div>
                            <strong><?php echo e(number_format($contract->rent_amount,0,',',' ')); ?> $</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <div class="text-muted small">Caution</div>
                            <strong><?php echo e(number_format($contract->deposit_amount,0,',',' ')); ?> $</strong>
                        </div>
                    </div>
                </div>

                <?php if($contract->terms): ?>
                <hr>
                <h6 class="text-muted small">CONDITIONS PARTICULIÈRES</h6>
                <p><?php echo e($contract->terms); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Paiements -->
        <div class="data-card">
            <div class="card-header"><i class="bi bi-cash-stack me-2"></i>Échéancier de paiement</div>
            <?php if($contract->payments->isEmpty()): ?>
                <div class="text-center text-muted py-4">Aucun paiement programmé</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Échéance</th><th>Montant</th><th>Statut</th><th>Date paiement</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $contract->payments->sortBy('due_date'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($payment->due_date->format('d/m/Y')); ?></td>
                            <td class="fw-600"><?php echo e(number_format($payment->amount,0,',',' ')); ?> $</td>
                            <td>
                                <span class="badge bg-<?php echo e(match($payment->status) {'payé'=>'success','en_attente'=>'warning','retard'=>'danger','partiel'=>'info', default=>'light'}); ?>">
                                    <?php echo e(ucfirst($payment->status)); ?>

                                </span>
                            </td>
                            <td><?php echo e($payment->paid_date?->format('d/m/Y') ?? '-'); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="data-card">
            <div class="card-header"><i class="bi bi-gear me-2"></i>Actions</div>
            <div class="p-3 d-flex flex-column gap-2">
                <a href="<?php echo e(route('contracts.edit', $contract)); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <?php if($contract->status === 'actif'): ?>
                <form action="<?php echo e(route('contracts.terminate', $contract)); ?>" method="POST" onsubmit="return confirm('Résilier ce contrat ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="btn btn-outline-warning w-100">
                        <i class="bi bi-x-circle me-1"></i>Résilier le contrat
                    </button>
                </form>
                <?php endif; ?>
                <form action="<?php echo e(route('contracts.destroy', $contract)); ?>" method="POST" onsubmit="return confirm('Supprimer définitivement ce contrat ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-1"></i>Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/contracts/show.blade.php ENDPATH**/ ?>