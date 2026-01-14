<?php $__env->startSection('content'); ?>
<!-- Header Start -->
<div class="container-fluid bg-primary py-5 mb-5 page-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">Video Gallery</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Video Gallery</li>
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
                <div class="gallery-item position-relative overflow-hidden rounded cursor-pointer" onclick="openVideoModal('<?php echo e(asset($item->file)); ?>')">
                    <video class="img-fluid w-100" style="height: 300px; object-fit: cover;">
                        <source src="<?php echo e(asset($item->file)); ?>#t=0.5" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-black bg-opacity-50 hover-bg-opacity-25 transition-all">
                         <i class="fa fa-play-circle fa-4x text-white"></i>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <div class="text-center">
            <p>No videos found.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Video Modal -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-black border-0">
            <div class="modal-header border-0 p-2">
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 d-flex justify-content-center">
                <video id="videoModalPlayer" class="w-100" controls style="max-height: 80vh;">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    </div>
</div>

<script>
    var videoModalEl = document.getElementById('videoModal');
    var videoPlayer = document.getElementById('videoModalPlayer');

    function openVideoModal(src) {
        videoPlayer.src = src;
        var myModal = new bootstrap.Modal(videoModalEl);
        myModal.show();
        // Play automatically
        videoPlayer.oncanplay = function() {
            videoPlayer.play();
        };
        // Fallback if already loaded
        videoPlayer.play().catch(e => console.log(e));
    }

    // Stop video when modal closes
    videoModalEl.addEventListener('hidden.bs.modal', function () {
        videoPlayer.pause();
        videoPlayer.src = ""; // Reset src to stop buffering
    })
</script>

<style>
    .cursor-pointer { cursor: pointer; }
    .transition-all { transition: all 0.3s ease; }
    .hover-bg-opacity-25:hover { background-color: rgba(0,0,0,0.25) !important; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/front/gallery/video.blade.php ENDPATH**/ ?>