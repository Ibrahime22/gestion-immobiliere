<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - Gestion Immobilière</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1a3c5e;
            --secondary: #2d6a9f;
            --accent: #f0a500;
            --success: #28a745;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fb;
            color: #2c3e50;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0; top: 0;
            background: linear-gradient(180deg, var(--primary) 0%, #0d2137 100%);
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s;
        }

        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand h4 {
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
        }

        .sidebar-brand span {
            color: var(--accent);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 10px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.2s;
            font-size: 0.9rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.1);
        }

        .sidebar .nav-link.active {
            background: var(--secondary);
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 8px;
        }

        .nav-section-title {
            color: rgba(255,255,255,0.4);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 15px 20px 5px;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            background: #fff;
            padding: 12px 24px;
            border-bottom: 1px solid #e8ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        }

        .topbar .page-title {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--primary);
        }

        .content-area {
            padding: 24px;
        }

        /* CARDS */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card .icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .stat-card .value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
        }

        .stat-card .label {
            color: #6c757d;
            font-size: 0.85rem;
        }

        /* TABLE */
        .data-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .data-card .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f2f5;
            padding: 16px 20px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .table th {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            background: #f8f9fa;
        }

        /* STATUS BADGES */
        .badge-disponible  { background: #d4edda; color: #155724; }
        .badge-loue        { background: #cce5ff; color: #004085; }
        .badge-maintenance { background: #fff3cd; color: #856404; }
        .badge-vendu       { background: #e2e3e5; color: #383d41; }

        /* BUTTONS */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }
        .btn-primary:hover {
            background: var(--secondary);
            border-color: var(--secondary);
        }

        /* ALERTS */
        .alert {
            border-radius: 10px;
            border: none;
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>

    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2">
            <div style="background:var(--accent);width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-building-fill text-dark fs-5"></i>
            </div>
            <div>
                <h4>Immo<span>Gestion</span></h4>
                <small style="color:rgba(255,255,255,0.5);font-size:0.7rem;">Plateforme de gestion</small>
            </div>
        </div>
    </div>

    <nav class="mt-2">
        <div class="nav-section-title">Principal</div>

        <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-grid-1x2-fill"></i> Tableau de bord
        </a>

        <div class="nav-section-title">Gestion</div>

        <a href="<?php echo e(route('properties.index')); ?>" class="nav-link <?php echo e(request()->routeIs('properties.*') ? 'active' : ''); ?>">
            <i class="bi bi-building"></i> Propriétés
        </a>

        <a href="<?php echo e(route('tenants.index')); ?>" class="nav-link <?php echo e(request()->routeIs('tenants.*') ? 'active' : ''); ?>">
            <i class="bi bi-people-fill"></i> Locataires
        </a>

        <a href="<?php echo e(route('contracts.index')); ?>" class="nav-link <?php echo e(request()->routeIs('contracts.*') ? 'active' : ''); ?>">
            <i class="bi bi-file-earmark-text-fill"></i> Contrats
        </a>

        <a href="<?php echo e(route('payments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('payments.*') ? 'active' : ''); ?>">
            <i class="bi bi-cash-stack"></i> Paiements
        </a>

        <div class="nav-section-title">Compte</div>

        <div class="px-3 py-2">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-person-fill text-dark small"></i>
                </div>
                <div>
                    <div style="color:#fff;font-size:0.85rem;font-weight:500;"><?php echo e(auth()->user()->name ?? 'Gestionnaire'); ?></div>
                    <div style="color:rgba(255,255,255,0.5);font-size:0.7rem;"><?php echo e(auth()->user()->role ?? 'Admin'); ?></div>
                </div>
            </div>
        </div>

        <form action="<?php echo e(route('logout')); ?>" method="POST" class="px-2">
            <?php echo csrf_field(); ?>
            <button type="submit" class="nav-link border-0 w-100 text-start"
                style="background:none;color:rgba(255,100,100,0.8);">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </button>
        </form>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="page-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small"><?php echo e(now()->translatedFormat('l d F Y')); ?></span>
            <?php echo $__env->yieldContent('topbar-actions'); ?>
        </div>
    </div>

    <!-- ALERTS -->
    <div class="content-area pb-0">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-x-circle me-2"></i><?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <ul class="mb-0 ps-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- PAGE CONTENT -->
    <div class="content-area">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/layouts/app.blade.php ENDPATH**/ ?>