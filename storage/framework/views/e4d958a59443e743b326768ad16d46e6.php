<?php $__env->startSection('content'); ?>
    <!-- Page Header Start -->
    <div class="container-fluid page-header" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px">
                <h3 class="display-4 text-white text-uppercase"><?php echo e($course->title); ?></h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo e(route('home')); ?>">Home</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase"><?php echo e($course->title); ?></p>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Course Detail Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <!-- Course Content - 75% --> 
                <div class="col-lg-9">
                    <div class="mb-5">
                        <?php if($course->image): ?>
                        <img class="img-fluid w-100 mb-4" src="<?php echo e(asset($course->image)); ?>" alt="<?php echo e($course->title); ?>" style="max-height: 400px; object-fit: cover; border-radius: 10px;">
                        <?php endif; ?>
                        
                        <h1 class="mb-4"><?php echo e($course->title); ?></h1>
                        
                        <div class="course-description">
                            <?php echo $course->description; ?>

                        </div>
                    </div>
                </div>

                <!-- Enquiry Form - 25% -->
                <div class="col-lg-3">
                    <div class="bg-light rounded p-4">
                        <h4 class="text-primary mb-4">Quick Enquiry</h4>
                        <form id="courseEnquiryForm" action="<?php echo e(route('query.submit')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="subject" value="Enquiry for <?php echo e($course->title); ?>">
                            
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control border-0" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control border-0" placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="phone" class="form-control border-0" placeholder="Your Phone">
                            </div>
                            <div class="mb-3">
                                <textarea name="msg" class="form-control border-0" rows="4" placeholder="Your Message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3">Submit Enquiry</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Course Detail End -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('#courseEnquiryForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                let btn = form.find('button[type="submit"]');
                let btnText = btn.html();

                $.ajax({
                    url: form.attr('action'),
                    method: "POST",
                    data: form.serialize(),
                    beforeSend: function() {
                        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Submitting...');
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Thank you! We will contact you soon.');
                        form[0].reset();
                        btn.prop('disabled', false).html(btnText);
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html(btnText);
                        let msg = "Error occurred. Please try again.";
                        if(xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        toastr.error(msg);
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/front/course-detail.blade.php ENDPATH**/ ?>