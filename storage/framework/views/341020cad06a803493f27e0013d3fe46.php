<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <?php if (isset($component)) { $__componentOriginal0f1e1c18620a01537b7924e43a775a2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0f1e1c18620a01537b7924e43a775a2a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app.navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0f1e1c18620a01537b7924e43a775a2a)): ?>
<?php $attributes = $__attributesOriginal0f1e1c18620a01537b7924e43a775a2a; ?>
<?php unset($__attributesOriginal0f1e1c18620a01537b7924e43a775a2a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0f1e1c18620a01537b7924e43a775a2a)): ?>
<?php $component = $__componentOriginal0f1e1c18620a01537b7924e43a775a2a; ?>
<?php unset($__componentOriginal0f1e1c18620a01537b7924e43a775a2a); ?>
<?php endif; ?>
        <div class="container-fluid py-4 px-5">

            <div class="row">
                <div class="col-12">

                    
                    <div class="row mt-3">
                        <div class="col">
                            <?php if(session('success')): ?>
                                <div class="alert alert-success">
                                    <?php echo e(session('success')); ?>

                                </div>
                            <?php endif; ?>
                            <div class="container">
                                <div class="card">
                                    <div class="card-header">
                                        <h3>Social Links</h3>
                                    </div>
                                    <div class="card-body">
                                        <form action="<?php echo e(route('admin.links.store')); ?>" method="POST"
                                            enctype="multipart/form-data">
                                            <?php echo csrf_field(); ?>

                                            <!-- Name -->
                                            <div class="mb-3">
                                                <label for="insta" class="form-label">Instagram</label>
                                                <input type="url" class="form-control" id="insta" name="insta"
                                                    value="<?php echo e($data->social_links['insta'] ?? ''); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="whtsp" class="form-label">Whatsapp</label>
                                                <input type="url" class="form-control" id="whtsp" name="whtsp"
                                                    value="<?php echo e($data->social_links['whtsp'] ?? ''); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="tele" class="form-label">Telegram</label>
                                                <input type="url" class="form-control" id="tele" name="tele"
                                                    value="<?php echo e($data->social_links['tele'] ?? ''); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="ytube" class="form-label">Youtube</label>
                                                <input type="url" class="form-control" id="ytube" name="ytube"
                                                    value="<?php echo e($data->social_links['ytube'] ?? ''); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="twitter" class="form-label">Twitter</label>
                                                <input type="url" class="form-control" id="twitter" name="twitter"
                                                    value="<?php echo e($data->social_links['twitter'] ?? ''); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="linkedin" class="form-label">Linkedin</label>
                                                <input type="url" class="form-control" id="linkedin"
                                                    name="linkedin" value="<?php echo e($data->social_links['linkedin'] ?? ''); ?>"
                                                    required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="fb" class="form-label">Facebook</label>
                                                <input type="url" class="form-control" id="fb" name="fb"
                                                    value="<?php echo e($data->social_links['fb'] ?? ''); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="maps" class="form-label">Map Location</label>
                                                <input type="text" class="form-control" id="map" name="map"
                                                    value="<?php echo e($data->social_links['map'] ?? ''); ?>" required>
                                            </div>


                                            <!-- Submit Button -->
                                            <button type="submit" class="btn btn-primary">
                                                Save Settings
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                </div>
    </main>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/social_links.blade.php ENDPATH**/ ?>