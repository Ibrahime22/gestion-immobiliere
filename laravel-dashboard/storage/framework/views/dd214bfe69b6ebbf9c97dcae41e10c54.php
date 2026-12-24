<?php $__env->startSection('title', $tenant->full_name); ?>
<?php $__env->startSection('page-title', 'Profil Locataire'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('tenants.edit', $tenant)); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil me-1"></i>Modifier</a>
    <a href="<?php echo e(route('tenants.index')); ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="data-card">
            <div class="p-4 text-center">
                <div style="width:80px;height:80px;border-radius:50%;background:#1a3c5e;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.8rem;margin:0 auto 12px">
                    <?php echo e(strtoupper(substr($tenant->first_name,0,1))); ?><?php echo e(strtoupper(substr($tenant->last_name,0,1))); ?>

                </div>
                <h4 class="mb-0"><?php echo e($tenant->full_name); ?></h4>
                <p class="text-muted"><?php echo e($tenant->profession ?? 'Profession non renseignée'); ?></p>

                <hr>
                <div class="text-start">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-envelope me-2"></i>Email</span>
                        <span><?php echo e($tenant->email); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-telephone me-2"></i>Téléphone</span>
                        <span><?php echo e($tenant->phone); ?></span>
                    </div>
                    <?php if($tenant->cin): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-card-text me-2"></i>CIN</span>
                        <span><?php echo e($tenant->cin); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if($tenant->birth_date): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-cake2 me-2"></i>Naissance</span>
                        <span><?php echo e($tenant->birth_date->format('d/m/Y')); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if($tenant->monthly_income): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-cash me-2"></i>Revenu mensuel</span>
                        <span><?php echo e(number_format($tenant->monthly_income,0,',',' ')); ?> $</span>
                    </div>
                    <?php endif; ?>
                    <?php if($tenant->address): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted"><i class="bi bi-geo-alt me-2"></i>Adresse</span>
                        <span class="text-end"><?php echo e($tenant->address); ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if($tenant->notes): ?>
                <hr>
                <div class="text-start">
                    <small class="text-muted fw-600 d-block mb-1">NOTES</small>
                    <p class="small"><?php echo e($tenant->notes); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="data-card mb-3">
            <div class="card-header"><i class="bi bi-house me-2"></i>Logement actuel</div>
            <div class="p-3">
                <?php if($tenant->activeContract): ?>
                    <?php $contract = $tenant->activeContract; ?>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1"><?php echo e($contract->property->title); ?></h6>
                            <small class="text-muted"><i class="bi bi-geo-alt"></i> <?php echo e($contract->property->full_address); ?></small>
                        </div>
                        <a href="<?php echo e(route('properties.show', $contract->property)); ?>" class="btn btn-sm btn-outline-primary">Voir le bien</a>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="text-muted small">Contrat</div>
                            <code><?php echo e($contract->contract_number); ?></code>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Loyer</div>
                            <strong><?php echo e(number_format($contract->rent_amount,0,',',' ')); ?> $</strong>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Fin de bail</div>
                            <strong><?php echo e($contract->end_date->format('d/m/Y')); ?></strong>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted py-3">
                        <i class="bi bi-house-x fs-1 d-block mb-2"></i>
                        Aucun logement actuel
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="data-card">
            <div class="card-header"><i class="bi bi-clock-history me-2"></i>Historique des contrats</div>
            <?php if($tenant->contracts->isEmpty()): ?>
                <div class="text-center text-muted py-4">Aucun contrat</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>N° Contrat</th><th>Propriété</th><th>Période</th><th>Statut</th></tr></thead>
                    <tbody>
                        <?php $__currentLoopData = $tenant->contracts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contract): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><code><?php echo e($contract->contract_number); ?></code></td>
                            <td><?php echo e($contract->property->title); ?></td>
                            <td><?php echo e($contract->start_date->format('d/m/Y')); ?> - <?php echo e($contract->end_date->format('d/m/Y')); ?></td>
                            <td><span class="badge bg-<?php echo e($contract->status === 'actif' ? 'success' : 'secondary'); ?>"><?php echo e(ucfirst($contract->status)); ?></span></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/tenants/show.blade.php ENDPATH**/ ?>