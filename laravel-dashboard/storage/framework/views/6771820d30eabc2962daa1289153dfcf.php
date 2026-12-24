<?php $__env->startSection('title', 'Contrats'); ?>
<?php $__env->startSection('page-title', 'Gestion des Contrats'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('contracts.create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nouveau contrat
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="data-card mb-3">
    <div class="p-3">
        <form method="GET" class="row g-2">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="N° contrat, locataire, propriété..."
                    value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Tous statuts</option>
                    <?php $__currentLoopData = ['actif','terminé','résilié','en_attente']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php echo e(request('status') == $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Filtrer</button>
            </div>
        </form>
    </div>
</div>

<div class="data-card">
    <div class="card-header"><?php echo e($contracts->total()); ?> contrat(s)</div>
    <?php if($contracts->isEmpty()): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-file-earmark-text fs-1 d-block mb-2"></i>
            Aucun contrat enregistré.
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>N° Contrat</th>
                    <th>Propriété</th>
                    <th>Locataire</th>
                    <th>Période</th>
                    <th>Loyer</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $contracts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contract): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><code class="text-primary"><?php echo e($contract->contract_number); ?></code></td>
                    <td><?php echo e($contract->property ? Str::limit($contract->property->title, 25) : 'Propriété supprimée'); ?></td>
                    <td><?php echo e($contract->tenant ? $contract->tenant->full_name : 'Locataire supprimé'); ?></td>
                    <td class="small"><?php echo e($contract->start_date->format('d/m/Y')); ?> → <?php echo e($contract->end_date->format('d/m/Y')); ?></td>
                    <td class="fw-600"><?php echo e(number_format($contract->rent_amount,0,',',' ')); ?> $</td>
                    <td>
                        <span class="badge bg-<?php echo e(match($contract->status) {'actif'=>'success','terminé'=>'secondary','résilié'=>'danger','en_attente'=>'warning', default=>'light'}); ?>">
                            <?php echo e(ucfirst($contract->status)); ?>

                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?php echo e(route('contracts.show', $contract)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('contracts.edit', $contract)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <?php if($contract->status === 'actif'): ?>
                            <form action="<?php echo e(route('contracts.terminate', $contract)); ?>" method="POST" onsubmit="return confirm('Résilier ce contrat ?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button class="btn btn-sm btn-outline-warning"><i class="bi bi-x-circle"></i></button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top"><?php echo e($contracts->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/contracts/index.blade.php ENDPATH**/ ?>