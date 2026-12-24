<?php $__env->startSection('title', 'Propriétés'); ?>
<?php $__env->startSection('page-title', 'Gestion des Propriétés'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('properties.create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nouvelle propriété
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<!-- STATS BAR -->
<div class="row g-2 mb-3">
    <?php $__currentLoopData = ['total' => ['Total', 'primary', 'building'], 'disponible' => ['Disponibles', 'success', 'check-circle'], 'loué' => ['Louées', 'info', 'house-check'], 'maintenance' => ['Maintenance', 'warning', 'tools']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-lg-3">
        <div class="stat-card py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="icon" style="background:var(--bs-<?php echo e($info[1]); ?>-bg,#e8f4fd);color:var(--bs-<?php echo e($info[1]); ?>,#1a3c5e)">
                    <i class="bi bi-<?php echo e($info[2]); ?>"></i>
                </div>
                <div>
                    <div class="value fs-4"><?php echo e($stats[$key]); ?></div>
                    <div class="label"><?php echo e($info[0]); ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<!-- FILTRES -->
<div class="data-card mb-3">
    <div class="card-header">
        <i class="bi bi-funnel me-2"></i>Filtrer les propriétés
    </div>
    <div class="p-3">
        <form method="GET" action="<?php echo e(route('properties.index')); ?>">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control form-control-sm"
                        placeholder="Rechercher par titre, référence, ville..."
                        value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select form-select-sm">
                        <option value="">Tous les types</option>
                        <?php $__currentLoopData = ['appartement','maison','villa','studio','commerce','bureau','terrain']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type); ?>" <?php echo e(request('type') == $type ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst($type)); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Tous les statuts</option>
                        <?php $__currentLoopData = ['disponible','loué','maintenance','vendu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst($status)); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="city" class="form-select form-select-sm">
                        <option value="">Toutes les villes</option>
                        <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($city); ?>" <?php echo e(request('city') == $city ? 'selected' : ''); ?>><?php echo e($city); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-search me-1"></i>Filtrer
                    </button>
                    <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- LISTE PROPRIÉTÉS -->
<div class="data-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><?php echo e($properties->total()); ?> propriété(s) trouvée(s)</span>
        <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-secondary active" id="btn-grid"><i class="bi bi-grid"></i></button>
            <button class="btn btn-outline-secondary" id="btn-list"><i class="bi bi-list-ul"></i></button>
        </div>
    </div>

    <?php if($properties->isEmpty()): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-building fs-1 d-block mb-2"></i>
            <p>Aucune propriété trouvée.</p>
            <a href="<?php echo e(route('properties.create')); ?>" class="btn btn-primary">
                <i class="bi bi-plus me-1"></i>Ajouter une propriété
            </a>
        </div>
    <?php else: ?>
        <!-- GRID VIEW -->
        <div class="p-3" id="grid-view">
            <div class="row g-3">
                <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius:10px;overflow:hidden">
                        <!-- Image ou placeholder -->
                        <div style="height:160px;background:linear-gradient(135deg,#1a3c5e,#2d6a9f);position:relative">
                            <?php if($property->image): ?>
                                <img src="<?php echo e(asset('storage/'.$property->image)); ?>" class="w-100 h-100" style="object-fit:cover">
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <i class="bi bi-building text-white" style="font-size:3rem;opacity:0.4"></i>
                                </div>
                            <?php endif; ?>
                            <div style="position:absolute;top:10px;left:10px">
                                <span class="badge bg-dark bg-opacity-75"><?php echo e(ucfirst($property->type)); ?></span>
                            </div>
                            <div style="position:absolute;top:10px;right:10px">
                                <span class="badge badge-<?php echo e($property->status === 'loué' ? 'loue' : $property->status); ?>">
                                    <?php echo e(ucfirst($property->status)); ?>

                                </span>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <div class="text-muted small mb-1"><code><?php echo e($property->reference); ?></code></div>
                            <h6 class="mb-1 fw-600"><?php echo e($property->title); ?></h6>
                            <div class="text-muted small mb-2">
                                <i class="bi bi-geo-alt"></i> <?php echo e($property->city); ?>

                            </div>
                            <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                <div>
                                    <div class="fw-700 text-primary"><?php echo e(number_format($property->rent_amount,0,',',' ')); ?> $/mois</div>
                                    <small class="text-muted"><?php echo e($property->surface); ?> m²</small>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="<?php echo e(route('properties.show', $property)); ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('properties.edit', $property)); ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?php echo e(route('properties.destroy', $property)); ?>" method="POST"
                                          onsubmit="return confirm('Supprimer cette propriété ?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- TABLE VIEW (hidden by default) -->
        <div id="list-view" style="display:none">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Propriété</th>
                            <th>Type</th>
                            <th>Ville</th>
                            <th>Surface</th>
                            <th>Loyer</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><code class="text-primary"><?php echo e($property->reference); ?></code></td>
                            <td><div class="fw-500"><?php echo e($property->title); ?></div></td>
                            <td><span class="badge bg-light text-dark"><?php echo e(ucfirst($property->type)); ?></span></td>
                            <td><?php echo e($property->city); ?></td>
                            <td><?php echo e($property->surface); ?> m²</td>
                            <td class="fw-600"><?php echo e(number_format($property->rent_amount,0,',',' ')); ?> $</td>
                            <td>
                                <span class="badge badge-<?php echo e($property->status === 'loué' ? 'loue' : $property->status); ?>">
                                    <?php echo e(ucfirst($property->status)); ?>

                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?php echo e(route('properties.show', $property)); ?>" class="btn btn-xs btn-outline-primary py-0 px-1">
                                        <i class="bi bi-eye small"></i>
                                    </a>
                                    <a href="<?php echo e(route('properties.edit', $property)); ?>" class="btn btn-xs btn-outline-secondary py-0 px-1">
                                        <i class="bi bi-pencil small"></i>
                                    </a>
                                    <form action="<?php echo e(route('properties.destroy', $property)); ?>" method="POST"
                                          onsubmit="return confirm('Supprimer ?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-xs btn-outline-danger py-0 px-1"><i class="bi bi-trash small"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PAGINATION -->
        <div class="p-3 border-top">
            <?php echo e($properties->links()); ?>

        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
document.getElementById('btn-grid').addEventListener('click', function() {
    document.getElementById('grid-view').style.display = 'block';
    document.getElementById('list-view').style.display = 'none';
    this.classList.add('active');
    document.getElementById('btn-list').classList.remove('active');
});
document.getElementById('btn-list').addEventListener('click', function() {
    document.getElementById('grid-view').style.display = 'none';
    document.getElementById('list-view').style.display = 'block';
    this.classList.add('active');
    document.getElementById('btn-grid').classList.remove('active');
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/properties/index.blade.php ENDPATH**/ ?>