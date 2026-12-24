<?php $__env->startSection('title', 'Tableau de bord'); ?>
<?php $__env->startSection('page-title', 'Tableau de bord'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <a href="<?php echo e(route('properties.create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Ajouter propriété
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<!-- STATS CARDS -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="value"><?php echo e($stats['total_properties']); ?></div>
                    <div class="label">Total Propriétés</div>
                </div>
                <div class="icon" style="background:#e8f4fd;color:#1a3c5e">
                    <i class="bi bi-building-fill"></i>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top d-flex gap-3">
                <small class="text-success"><i class="bi bi-circle-fill" style="font-size:8px"></i> <?php echo e($stats['disponible']); ?> dispo</small>
                <small class="text-primary"><i class="bi bi-circle-fill" style="font-size:8px"></i> <?php echo e($stats['rented']); ?> loués</small>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="value"><?php echo e($stats['total_tenants']); ?></div>
                    <div class="label">Locataires</div>
                </div>
                <div class="icon" style="background:#fff3cd;color:#856404">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top">
                <small class="text-muted"><?php echo e($stats['active_contracts']); ?> contrats actifs</small>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="value"><?php echo e(number_format($stats['monthly_revenue'], 0, ',', ' ')); ?> $</div>
                    <div class="label">Revenus du mois</div>
                </div>
                <div class="icon" style="background:#d4edda;color:#155724">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top">
                <small class="text-muted"><?php echo e(now()->translatedFormat('F Y')); ?></small>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="value text-<?php echo e($stats['overdue_payments'] > 0 ? 'danger' : 'success'); ?>">
                        <?php echo e($stats['pending_payments']); ?>

                    </div>
                    <div class="label">Paiements en attente</div>
                </div>
                <div class="icon" style="background:#f8d7da;color:#721c24">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top">
                <small class="text-danger"><?php echo e($stats['overdue_payments']); ?> en retard</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- GRAPHIQUE REVENUS -->
    <div class="col-lg-8">
        <div class="data-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Revenus des 6 derniers mois</span>
            </div>
            <div class="p-3">
                <canvas id="revenueChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- RÉPARTITION TYPES -->
    <div class="col-lg-4">
        <div class="data-card h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart-fill me-2 text-warning"></i>Répartition par type
            </div>
            <div class="p-3">
                <canvas id="typeChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- DERNIÈRES PROPRIÉTÉS -->
    <div class="col-lg-7">
        <div class="data-card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-building me-2"></i>Dernières propriétés</span>
                <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Propriété</th>
                            <th>Loyer</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><code class="text-primary"><?php echo e($property->reference); ?></code></td>
                            <td>
                                <div class="fw-500"><?php echo e(Str::limit($property->title, 25)); ?></div>
                                <small class="text-muted"><?php echo e($property->city); ?></small>
                            </td>
                            <td class="fw-600"><?php echo e(number_format($property->rent_amount, 0, ',', ' ')); ?> $/mois</td>
                            <td>
                                <span class="badge badge-<?php echo e($property->status === 'loué' ? 'loue' : $property->status); ?>">
                                    <?php echo e(ucfirst($property->status)); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Aucune propriété enregistrée</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ALERTES PAIEMENTS -->
    <div class="col-lg-5">
        <div class="data-card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-bell-fill me-2 text-danger"></i>Paiements urgents</span>
                <a href="<?php echo e(route('payments.index')); ?>" class="btn btn-sm btn-outline-danger">Voir tout</a>
            </div>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $urgentPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="list-group-item px-3 py-2">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="fw-500 small"><?php echo e($payment->contract->tenant->full_name ?? 'N/A'); ?></div>
                            <small class="text-muted"><?php echo e(Str::limit($payment->contract->property->title ?? '', 20)); ?></small>
                        </div>
                        <div class="text-end">
                            <div class="fw-600 text-danger small"><?php echo e(number_format($payment->amount, 0, ',', ' ')); ?> $</div>
                            <small class="text-muted"><?php echo e($payment->due_date->format('d/m/Y')); ?></small>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="list-group-item text-center text-muted py-4">
                    <i class="bi bi-check-circle text-success fs-4 d-block mb-1"></i>
                    Aucun paiement urgent
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if($expiringContracts->count() > 0): ?>
        <div class="data-card mt-3">
            <div class="card-header">
                <i class="bi bi-calendar-x me-2 text-warning"></i>Contrats expirant bientôt
            </div>
            <div class="list-group list-group-flush">
                <?php $__currentLoopData = $expiringContracts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contract): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="list-group-item px-3 py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small fw-500"><?php echo e($contract->property->title); ?></div>
                            <small class="text-muted"><?php echo e($contract->tenant->full_name); ?></small>
                        </div>
                        <span class="badge bg-warning text-dark">
                            <?php echo e($contract->end_date->diffForHumans()); ?>

                        </span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// Graphique Revenus
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($revenueChart, 'month')); ?>,
        datasets: [{
            label: 'Revenus ($)',
            data: <?php echo json_encode(array_column($revenueChart, 'amount')); ?>,
            backgroundColor: 'rgba(26, 60, 94, 0.8)',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f0f2f5' } },
            x: { grid: { display: false } }
        }
    }
});

// Graphique Types
const typeCtx = document.getElementById('typeChart').getContext('2d');
const typeData = <?php echo json_encode($propertyTypes); ?>;
new Chart(typeCtx, {
    type: 'doughnut',
    data: {
        labels: Object.keys(typeData).map(t => t.charAt(0).toUpperCase() + t.slice(1)),
        datasets: [{
            data: Object.values(typeData),
            backgroundColor: ['#1a3c5e','#2d6a9f','#f0a500','#28a745','#dc3545','#6c757d','#17a2b8'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } },
        cutout: '65%'
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/dashboard/index.blade.php ENDPATH**/ ?>