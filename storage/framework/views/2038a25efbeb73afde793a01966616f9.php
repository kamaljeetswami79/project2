<?php $__env->startSection('content'); ?>
<section class="about-hero position-relative"
style='background: url("<?php echo e(asset('front/images/contact-bg.png')); ?>")
center/cover no-repeat;'>
<div class="contact-hero-content">
<span class="hero-line"></span>
<h2 style="text-align: center; margin:60px 0;"><?php echo e($data->title); ?></h2>
</div>
</section>
<div class="container">
<div class="row">
<div class="col">
<?php echo $data->content; ?>

</div>
</div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/front/page.blade.php ENDPATH**/ ?>