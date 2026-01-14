<?php $__env->startSection('content'); ?>
    <!-- Page Header Start -->
    <div class="container-fluid page-header" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px">
                <h3 class="display-4 text-white text-uppercase"><?php echo e($data->title); ?></h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo e(route('home')); ?>">Home</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                     <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo e(route('blog')); ?>">Blog</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase"><?php echo e($data->title); ?></p>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Blog Detail Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <!-- Blog Detail Content -->
                    <div class="mb-5">
                        <?php if($data->image): ?>
                        <img class="img-fluid w-100 rounded mb-5" src="<?php echo e(asset($data->image)); ?>" alt="<?php echo e($data->title); ?>" style="object-fit:cover; max-height: 500px;">
                        <?php endif; ?>
                        <div class="mb-4">
                            <span class="text-primary text-uppercase me-2"><i class="fa fa-user me-2"></i><?php echo e($data->author ?? 'Admin'); ?></span>
                            <span class="text-primary text-uppercase"><i class="fa fa-calendar me-2"></i><?php echo e($data->published_at ? \Carbon\Carbon::parse($data->published_at)->format('d M, Y') : $data->created_at->format('d M, Y')); ?></span>
                        </div>
                        <h1 class="mb-4"><?php echo e($data->title); ?></h1>
                        
                        <div class="blog-content">
                            <?php echo $data->content; ?>

                        </div>
                    </div>
                    <!-- Blog Detail Content End -->
                </div>

                <!-- Sidebar Start -->
                <div class="col-lg-4">
                    <!-- Recent Post Start -->
                    <?php if(isset($related) && $related->count() > 0): ?>
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Recent Post</h3>
                        </div>
                        <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex rounded overflow-hidden mb-3">
                            <?php if($item->image): ?>
                            <img class="img-fluid" src="<?php echo e(asset($item->image)); ?>" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            <?php else: ?>
                            <img class="img-fluid" src="<?php echo e(asset('front/img/course-1.jpg')); ?>" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            <?php endif; ?>
                            <a href="<?php echo e(route('blog', $item->slug)); ?>" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0 w-100">
                                <?php echo e(Str::limit($item->title, 50)); ?>

                            </a>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                    <!-- Recent Post End -->
                </div>
                <!-- Sidebar End -->
            </div>
        </div>
    </div>
    <!-- Blog Detail End -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/front/blog-detail.blade.php ENDPATH**/ ?>