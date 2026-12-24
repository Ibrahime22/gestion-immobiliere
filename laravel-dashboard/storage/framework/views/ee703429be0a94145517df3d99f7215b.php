<?php $__env->startSection('title', 'Locataires'); ?>
<?php $__env->startSection('page-title', 'Gestion des Locataires'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('tenants.create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nouveau locataire
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="data-card mb-3">
    <div class="p-3">
        <form method="GET">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Rechercher par nom, email, téléphone..."
                    value="<?php echo e(request('search')); ?>">
                <button class="btn btn-primary">Rechercher</button>
            </div>
        </form>
    </div>
</div>

<div class="data-card">
    <div class="card-header"><?php echo e($tenants->total()); ?> locataire(s)</div>

    <?php if($tenants->isEmpty()): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-people fs-1 d-block mb-2"></i>
            Aucun locataire enregistré.
            <a href="<?php echo e(route('tenants.create')); ?>" class="btn btn-primary mt-2 d-block mx-auto" style="width:fit-content">
                <i class="bi bi-plus me-1"></i>Ajouter un locataire
            </a>
        </div>
    <?php else: ?>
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
                <?php $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:36px;height:36px;border-radius:50%;background:#1a3c5e;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.85rem">
                                <?php echo e(strtoupper(substr($tenant->first_name,0,1))); ?><?php echo e(strtoupper(substr($tenant->last_name,0,1))); ?>

                            </div>
                            <div class="fw-500"><?php echo e($tenant->full_name); ?></div>
                        </div>
                    </td>
                    <td>
                        <div><?php echo e($tenant->email); ?></div>
                        <small class="text-muted"><?php echo e($tenant->phone); ?></small>
                    </td>
                    <td><?php echo e($tenant->profession ?? '-'); ?></td>
                    <td>
                        <?php if($tenant->activeContract): ?>
                            <span class="badge bg-primary"><?php echo e(Str::limit($tenant->activeContract->property->title ?? '', 20)); ?></span>
                        <?php else: ?>
                            <span class="text-muted small">Aucune</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?php echo e(route('tenants.show', $tenant)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('tenants.edit', $tenant)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form action="<?php echo e(route('tenants.destroy', $tenant)); ?>" method="POST" onsubmit="return confirm('Supprimer ce locataire ?')">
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
    <div class="p-3 border-top"><?php echo e($tenants->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/tenants/index.blade.php ENDPATH**/ ?>