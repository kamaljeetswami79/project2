<?php $__env->startSection('content'); ?>
<!-- Header Start -->
<div class="container-fluid bg-primary py-5 mb-5 page-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">Photo Gallery</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Photo Gallery</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Header End -->

<div class="container-xxl py-5">
    <div class="container">
        <?php if($data->count() > 0): ?>
        <div class="row g-4">
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-item position-relative overflow-hidden rounded cursor-pointer" onclick="openPhotoModal('<?php echo e(asset($item->file)); ?>')">
                    <img class="img-fluid w-100" src="<?php echo e(asset($item->file)); ?>" alt="" style="height: 300px; object-fit: cover; cursor: pointer;">
                    
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <div class="text-center">
            <p>No photos found.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Photo Modal -->
<div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen">
        <div class="modal-content" style="background-color: rgba(0,0,0,0.9);">
            <div class="modal-body p-0 d-flex align-items-center justify-content-center position-relative w-100 h-100">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-4" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1060; opacity: 1; transform: scale(1.5);"></button>
                <img id="photoModalImg" src="" class="img-fluid shadow-lg" style="max-height: 90vh; max-width: 90vw; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<script>
    function openPhotoModal(src) {
        document.getElementById('photoModalImg').src = src;
        var myModal = new bootstrap.Modal(document.getElementById('photoModal'));
        myModal.show();
    }
</script>

<style>
    .cursor-pointer { cursor: pointer; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/front/gallery/photo.blade.php ENDPATH**/ ?>