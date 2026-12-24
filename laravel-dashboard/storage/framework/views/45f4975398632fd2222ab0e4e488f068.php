<?php $__env->startSection('title', isset($property) ? 'Modifier propriété' : 'Nouvelle propriété'); ?>
<?php $__env->startSection('page-title', isset($property) ? 'Modifier la propriété' : 'Nouvelle propriété'); ?>

<?php $__env->startSection('content'); ?>
<div class="data-card">
    <div class="card-header">
        <i class="bi bi-<?php echo e(isset($property) ? 'pencil' : 'plus-circle'); ?> me-2"></i>
        <?php echo e(isset($property) ? 'Modifier "' . $property->title . '"' : 'Ajouter une nouvelle propriété'); ?>

    </div>
    <div class="p-4">
        <form action="<?php echo e(isset($property) ? route('properties.update', $property) : route('properties.store')); ?>"
              method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if(isset($property)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

            <div class="row g-3">
                <!-- Titre -->
                <div class="col-md-8">
                    <label class="form-label">Titre *</label>
                    <input type="text" name="title" class="form-control" required
                        value="<?php echo e(old('title', $property->title ?? '')); ?>">
                </div>

                <!-- Type -->
                <div class="col-md-4">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <?php $__currentLoopData = ['appartement','maison','villa','studio','commerce','bureau','terrain']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type); ?>" <?php echo e(old('type', $property->type ?? '') == $type ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst($type)); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Description -->
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control"><?php echo e(old('description', $property->description ?? '')); ?></textarea>
                </div>

                <!-- Adresse -->
                <div class="col-md-6">
                    <label class="form-label">Adresse *</label>
                    <input type="text" name="address" class="form-control" required
                        value="<?php echo e(old('address', $property->address ?? '')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Ville *</label>
                    <input type="text" name="city" class="form-control" required
                        value="<?php echo e(old('city', $property->city ?? '')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Code postal *</label>
                    <input type="text" name="postal_code" class="form-control" required
                        value="<?php echo e(old('postal_code', $property->postal_code ?? '')); ?>">
                </div>

                <hr class="my-2">

                <!-- Caractéristiques -->
                <div class="col-md-3">
                    <label class="form-label">Surface (m²) *</label>
                    <input type="number" step="0.01" name="surface" class="form-control" required
                        value="<?php echo e(old('surface', $property->surface ?? '')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pièces</label>
                    <input type="number" name="rooms" class="form-control"
                        value="<?php echo e(old('rooms', $property->rooms ?? '')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Chambres</label>
                    <input type="number" name="bedrooms" class="form-control"
                        value="<?php echo e(old('bedrooms', $property->bedrooms ?? '')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Salles de bain</label>
                    <input type="number" name="bathrooms" class="form-control"
                        value="<?php echo e(old('bathrooms', $property->bathrooms ?? '')); ?>">
                </div>

                <!-- Équipements -->
                <div class="col-12">
                    <label class="form-label d-block">Équipements</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="has_parking" value="1"
                            id="hasParking" <?php echo e(old('has_parking', $property->has_parking ?? false) ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="hasParking">
                            <i class="bi bi-p-circle"></i> Parking
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="has_elevator" value="1"
                            id="hasElevator" <?php echo e(old('has_elevator', $property->has_elevator ?? false) ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="hasElevator">
                            <i class="bi bi-arrow-up-square"></i> Ascenseur
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="is_furnished" value="1"
                            id="isFurnished" <?php echo e(old('is_furnished', $property->is_furnished ?? false) ? 'checked' : ''); ?>>
                        <label class="form-check-label" for="isFurnished">
                            <i class="bi bi-house-door"></i> Meublé
                        </label>
                    </div>
                </div>

                <hr class="my-2">

                <!-- Prix -->
                <div class="col-md-4">
                    <label class="form-label">Valeur / Prix ($) *</label>
                    <input type="number" step="0.01" name="price" class="form-control" required
                        value="<?php echo e(old('price', $property->price ?? '')); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Loyer mensuel ($) *</label>
                    <input type="number" step="0.01" name="rent_amount" class="form-control" required
                        value="<?php echo e(old('rent_amount', $property->rent_amount ?? '')); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Statut *</label>
                    <select name="status" class="form-select" required>
                        <?php $__currentLoopData = ['disponible','loué','maintenance','vendu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php echo e(old('status', $property->status ?? 'disponible') == $status ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst($status)); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Image -->
                <div class="col-12">
                    <label class="form-label">Photo</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if(isset($property) && $property->image): ?>
                        <small class="text-muted">Photo actuelle: <?php echo e($property->image); ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg me-1"></i>Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-<?php echo e(isset($property) ? 'check-lg' : 'plus-lg'); ?> me-1"></i>
                    <?php echo e(isset($property) ? 'Enregistrer les modifications' : 'Créer la propriété'); ?>

                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ibrahima/Downloads/immobilier/laravel-dashboard/resources/views/properties/create.blade.php ENDPATH**/ ?>