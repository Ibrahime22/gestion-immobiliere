<?php $__env->startSection('title', $property->title); ?>
<?php $__env->startSection('page-title', 'Détail Propriété'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('properties.edit', $property)); ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-pencil me-1"></i>Modifier
    </a>
    <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3">
    <!-- COLONNE PRINCIPALE -->
    <div class="col-lg-8">
        <div class="data-card mb-3">
            <div style="height:240px;background:linear-gradient(135deg,#1a3c5e,#2d6a9f);border-radius:12px 12px 0 0;position:relative;overflow:hidden">
                <?php if($property->image): ?>
                    <img src="<?php echo e(asset('storage/'.$property->image)); ?>" class="w-100 h-100" style="object-fit:cover">
                <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <i class="bi bi-building text-white" style="font-size:5rem;opacity:0.3"></i>
                    </div>
                <?php endif; ?>
                <div style="position:absolute;top:15px;left:15px">
                    <span class="badge bg-dark bg-opacity-75 fs-6"><?php echo e(ucfirst($property->type)); ?></span>
                </div>
                <div style="position:absolute;top:15px;right:15px">
                    <span class="badge badge-<?php echo e($property->status === 'loué' ? 'loue' : $property->status); ?> fs-6">
                        <?php echo e(ucfirst($property->status)); ?>

                    </span>
                </div>
            </div>
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <code class="text-primary"><?php echo e($property->reference); ?></code>
                        <h3 class="mt-1 mb-0"><?php echo e($property->title); ?></h3>
                        <p class="text-muted mb-0"><i class="bi bi-geo-alt"></i> <?php echo e($property->full_address); ?></p>
                    </div>
                    <div class="text-end">
                        <div class="fs-3 fw-700 text-primary"><?php echo e(number_format($property->rent_amount,0,',',' ')); ?> $</div>
                        <small class="text-muted">par mois</small>
                    </div>
                </div>

                <?php if($property->description): ?>
                <hr>
                <p><?php echo e($property->description); ?></p>
                <?php endif; ?>

                <hr>

                <!-- Caractéristiques -->
                <div class="row text-center g-2">
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <i class="bi bi-arrows-angle-expand fs-4 text-primary"></i>
                            <div class="fw-600 mt-1"><?php echo e($property->surface); ?> m²</div>
                            <small class="text-muted">Surface</small>
                        </div>
                    </div>
                    <?php if($property->rooms): ?>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <i class="bi bi-door-open fs-4 text-primary"></i>
                            <div class="fw-600 mt-1"><?php echo e($property->rooms); ?></div>
                            <small class="text-muted">Pièces</small>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if($property->bedrooms): ?>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <i class="bi bi-moon-stars fs-4 text-primary"></i>
                            <div class="fw-600 mt-1"><?php echo e($property->bedrooms); ?></div>
                            <small class="text-muted">Chambres</small>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if($property->bathrooms): ?>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <i class="bi bi-droplet fs-4 text-primary"></i>
                            <div class="fw-600 mt-1"><?php echo e($property->bathrooms); ?></div>
                            <small class="text-muted">SDB</small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Équipements -->
                <div class="mt-3 d-flex gap-2">
                    <span class="badge <?php echo e($property->has_parking ? 'bg-success' : 'bg-light text-muted'); ?>">
                        <i class="bi bi-p-circle"></i> Parking
                    </span>
                    <span class="badge <?php echo e($property->has_elevator ? 'bg-success' : 'bg-light text-muted'); ?>">
                        <i class="bi bi-arrow-up-square"></i> Ascenseur
                    </span>
                    <span class="badge <?php echo e($property->is_furnished ? 'bg-success' : 'bg-light text-muted'); ?>">
                        <i class="bi bi-house-door"></i> Meublé
                    </span>
                </div>
            </div>
        </div>

        <!-- HISTORIQUE CONTRATS -->
        <div class="data-card">
            <div class="card-header">
                <i class="bi bi-file-earmark-text me-2"></i>Historique des contrats
            </div>
            <?php if($property->contracts->isEmpty()): ?>
                <div class="text-center text-muted py-4">Aucun contrat pour cette propriété</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>N° Contrat</th><th>Locataire</th><th>Période</th><th>Loyer</th><th>Statut</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $property->contracts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contract): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><code><?php echo e($contract->contract_number); ?></code></td>
                                <td><?php echo e($contract->tenant->full_name); ?></td>
                                <td><?php echo e($contract->start_date->format('d/m/Y')); ?> - <?php echo e($contract->end_date->format('d/m/Y')); ?></td>
                                <td><?php echo e(number_format($contract->rent_amount,0,',',' ')); ?> $</td>
                                <td><span class="badge bg-<?php echo e($contract->status === 'actif' ? 'success' : 'secondary'); ?>"><?php echo e(ucfirst($contract->status)); ?></span></td>
                                <td><a href="<?php echo e(route('contracts.show', $contract)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- SIDEBAR -->
    <div class="col-lg-4">
        <!-- Locataire actuel -->
        <div class="data-card mb-3">
            <div class="card-header"><i class="bi bi-person me-2"></i>Locataire actuel</div>
            <div class="p-3">
                <?php if($property->activeContract): ?>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:48px;height:48px;border-radius:50%;background:#1a3c5e;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700">
                            <?php echo e(strtoupper(substr($property->activeContract->tenant->first_name,0,1))); ?>

                        </div>
                        <div>
                            <div class="fw-600"><?php echo e($property->activeContract->tenant->full_name); ?></div>
                            <small class="text-muted"><?php echo e($property->activeContract->tenant->phone); ?></small>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Contrat</span>
                        <span><?php echo e($property->activeContract->contract_number); ?></span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Fin de bail</span>
                        <span><?php echo e($property->activeContract->end_date->format('d/m/Y')); ?></span>
                    </div>
                    <a href="<?php echo e(route('tenants.show', $property->activeContract->tenant)); ?>" class="btn btn-sm btn-outline-primary w-100 mt-2">
                        Voir le profil
                    </a>
                <?php else: ?>
                    <div class="text-center text-muted py-3">
                        <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                        Aucun locataire actif
                    </div>
                    <a href="<?php echo e(route('contracts.create')); ?>" class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-plus-lg me-1"></i>Créer un contrat
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Propriétaire -->
        <div class="data-card mb-3">
            <div class="card-header"><i class="bi bi-shield-check me-2"></i>Gestionnaire</div>
            <div class="p-3">
                <div class="fw-600"><?php echo e($property->owner->name ?? 'N/A'); ?></div>
                <small class="text-muted"><?php echo e($property->owner->email ?? ''); ?></small>
            </div>
        </div>

        <!-- Actions -->
        <div class="data-card">
            <div class="card-header"><i class="bi bi-gear me-2"></i>Actions</div>
            <div class="p-3 d-flex flex-column gap-2">
                <a href="<?php echo e(route('properties.edit', $property)); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <form action="<?php echo e(route('properties.destroy', $property)); ?>" method="POST"
                      onsubmit="return confirm('Supprimer définitivement cette propriété ?')">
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/properties/show.blade.php ENDPATH**/ ?>