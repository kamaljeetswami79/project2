<?php $__env->startSection('content'); ?>
    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div class="owl-carousel header-carousel position-relative">
            <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="<?php echo e(asset($slider->image)); ?>" alt="<?php echo e($slider->title); ?>">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                    style="background: rgba(24, 29, 56, .3);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown"><?php echo e($slider->sub_title); ?></h5>
                                <h1 class="display-3 text-white animated slideInDown"><?php echo e($slider->title); ?></h1>
                                <p class="fs-5 text-white mb-4 pb-2"><?php echo e($slider->description); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-graduation-cap text-primary mb-4"></i>
                            <h5 class="mb-3">Skilled Instructors</h5>
                            <p>Learn from experienced and dedicated instructors who have deep knowledge of defence examinations and competitive training. Our mentors guide students with discipline, strategy, and personal attention.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-globe text-primary mb-4"></i>
                            <h5 class="mb-3">Online & Offline Classes</h5>
                            <p>We provide structured online classes for theory subjects, ensuring uninterrupted learning for students who cannot attend physical sessions. Recorded and live sessions are designed for clarity and convenience.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-home text-primary mb-4"></i>
                            <h5 class="mb-3">Residential Training</h5>
                            <p>Our fully residential campus offers a disciplined environment with proper accommodation, meals, and daily routine, helping students stay focused on their physical and academic preparation.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-book-open text-primary mb-4"></i>
                            <h5 class="mb-3">Library & Study Material</h5>
                            <p>Access a well-equipped library and updated study material prepared according to the latest defence exam patterns, including written exams, physical tests, and interviews.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="<?php echo e(asset('front/img/about.png')); ?>"
                            alt="" >
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                    <h1 class="mb-4">Welcome to Vivekanand Defence Academy</h1>
                    <p class="mb-4">Vivekanand Defence Academy is a dedicated institution committed to preparing young aspirants for careers in the Indian Armed Forces and other competitive services. We focus on developing discipline, confidence, physical fitness, and academic excellence through a structured and result-oriented training approach.</p>
                    <p class="mb-4">Our academy provides a balanced combination of written exam preparation, physical training, and personality development under the guidance of experienced instructors. With a disciplined residential environment and student-focused methodology, we help aspirants move one step closer to their dream of serving the nation.</p>
                    <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Skilled & Experienced Instructors</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Online & Offline Learning Support</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Structured Physical Training Program</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Defence-Oriented Curriculum</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Personality & Interview Guidance</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Focused & Disciplined Environment</p>
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5 mt-2" href="/about">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Categories Start -->
    <div class="container-xxl py-5 category">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Gallery</h6>
                <h1 class="mb-5">Sweet Memories</h1>
            </div>
            
            <?php if(isset($gallery) && $gallery->count() > 0): ?>
                <div class="row g-3">
                    <?php
                        $count = $gallery->count();
                        $items = $gallery->values();
                    ?>

                    
                     <div class="col-lg-7 col-md-6">
                        <div class="row g-3">
                            
                            <?php if(isset($items[0])): ?>
                            <div class="col-lg-12 col-md-12 wow zoomIn" data-wow-delay="0.1s">
                                <a class="position-relative d-block overflow-hidden" href="<?php echo e(route('photo-gallery')); ?>">
                                    <img class="img-fluid w-100" src="<?php echo e(asset($items[0]->file)); ?>" alt="" style="height: 350px; object-fit: cover;">
                                </a>
                            </div>
                            <?php endif; ?>

                             
                            <?php if(isset($items[1])): ?>
                            <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.3s">
                                <a class="position-relative d-block overflow-hidden" href="<?php echo e(route('photo-gallery')); ?>">
                                    <img class="img-fluid w-100" src="<?php echo e(asset($items[1]->file)); ?>" alt="" style="height: 250px; object-fit: cover;">
                                </a>
                            </div>
                            <?php endif; ?>

                             
                            <?php if(isset($items[2])): ?>
                            <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.5s">
                                <a class="position-relative d-block overflow-hidden" href="<?php echo e(route('photo-gallery')); ?>">
                                    <img class="img-fluid w-100" src="<?php echo e(asset($items[2]->file)); ?>" alt="" style="height: 250px; object-fit: cover;">
                                </a>
                            </div>
                             <?php endif; ?>
                        </div>
                    </div>

                    
                    <?php if(isset($items[3])): ?>
                    <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                        <a class="position-relative d-block h-100 overflow-hidden" href="<?php echo e(route('photo-gallery')); ?>">
                            <img class="img-fluid position-absolute w-100 h-100" src="<?php echo e(asset($items[3]->file)); ?>"
                                alt="" style="object-fit: cover;">
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="text-center">
                    <p>Coming Soon...</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- Categories Start -->


    <!-- Courses Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Courses</h6>
                <h1 class="mb-5">Popular Courses</h1>
            </div>
            <div class="<?php echo e($courses->count() > 3 ? 'owl-carousel course-carousel' : 'row g-4 justify-content-center'); ?>">
                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="<?php echo e($courses->count() > 3 ? 'course-item-wrap' : 'col-lg-4 col-md-6'); ?> wow fadeInUp" data-wow-delay="0.1s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <?php if($course->image): ?>
                            <img class="img-fluid" src="<?php echo e(asset($course->image)); ?>" alt="<?php echo e($course->title); ?>" style="height: 250px; width: 100%; object-fit: cover;">
                            <?php else: ?>
                            <img class="img-fluid" src="<?php echo e(asset('front/img/course-1.jpg')); ?>" alt="<?php echo e($course->title); ?>" style="height: 250px; width: 100%; object-fit: cover;">
                            <?php endif; ?>
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="<?php echo e(route('course.show', $course->slug)); ?>" class="flex-shrink-0 btn btn-sm btn-primary px-3"
                                    style="border-radius: 30px;">View Details</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h5 class="mb-4"><?php echo e($course->title); ?></h5>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <!-- Courses End -->


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Instructors</h6>
                <h1 class="mb-5">Expert Instructors</h1>
            </div>
            <div class="<?php echo e($instructors->count() > 4 ? 'owl-carousel team-carousel' : 'row g-4'); ?> wow fadeInUp" data-wow-delay="0.1s">
                <?php $__currentLoopData = $instructors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $instructor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="<?php echo e($instructors->count() > 4 ? 'team-item-wrap h-100' : 'col-lg-3 col-md-6'); ?>">
                    <div class="team-item bg-light h-100 d-flex flex-column">
                        <div class="overflow-hidden" style="height: 300px;">
                            <img class="img-fluid w-100 h-100" src="<?php echo e(asset($instructor->image)); ?>" alt="<?php echo e($instructor->name); ?>" style="object-fit: cover;">
                        </div>
                        <div class="text-center p-4 mt-auto">
                            <h5 class="mb-0"><?php echo e($instructor->name); ?></h5>
                            <small class="text-primary d-block mb-1"><?php echo e($instructor->designation); ?></small>
                            <small><?php echo e($instructor->experience); ?></small>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- student Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">OUR SELECTED STUDENTS</h6>
                <h3 class="mb-5">SELECTED STUDENT FROM VIVEKANAND DEFENCE ACADEMY</h3>
            </div>
            <div class="<?php echo e($selected_students->count() > 4 ? 'owl-carousel student-carousel' : 'row g-4 justify-content-center'); ?>">
                <?php $__currentLoopData = $selected_students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="<?php echo e($selected_students->count() > 4 ? 'testimonial-item-wrap' : 'col-lg-3 col-md-6 text-center'); ?>">
                    <div class="testimonial-item text-center">
                        <img class="border rounded-circle p-2 mx-auto mb-3" src="<?php echo e(asset($student->image)); ?>"
                            style="width: 200px; height: 200px; object-fit: cover;">
                        <h5 class="mb-0"><?php echo e($student->name); ?></h5>
                        <p class="text-muted mb-0"><small>S/O <?php echo e($student->fathers_name); ?></small></p>
                        <p class="text-muted mb-1"><small><i class="fa fa-map-marker-alt text-primary"></i> <?php echo e($student->location_name); ?></small></p>
                        <p class="text-primary fw-bold mb-2"><?php echo e($student->selected_for); ?></p>
                        <div class="testimonial-text bg-light text-center p-4">
                            <p class="mb-0">Selected from Vivekanand Defence Academy. We are proud of our student's success.</p>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <!-- Student End -->

    <!-- Blog Start -->
    <?php if(isset($blogs) && $blogs->count() > 0): ?>
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">Latest Blog</h6>
                <h1 class="mb-5">Our Latest Blog Posts</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden" style="border-radius: 10px;">
                            <?php if($blog->image): ?>
                                <img class="img-fluid" src="<?php echo e(asset($blog->image)); ?>" alt="<?php echo e($blog->title); ?>" style="width: 100%; height: 250px; object-fit: cover;">
                            <?php else: ?>
                                <img class="img-fluid" src="<?php echo e(asset('front/img/course-1.jpg')); ?>" alt="<?php echo e($blog->title); ?>" style="width: 100%; height: 250px; object-fit: cover;"> <!-- Fallback -->
                            <?php endif; ?>
                        </div>
                        <div class="p-4">
                            <div class="d-flex mb-3">
                                <small class="me-3"><i class="fa fa-user text-primary me-2"></i><?php echo e($blog->author ?? 'Admin'); ?></small>
                                <small><i class="fa fa-calendar text-primary me-2"></i><?php echo e($blog->published_at ? \Carbon\Carbon::parse($blog->published_at)->format('d M, Y') : $blog->created_at->format('d M, Y')); ?></small>
                            </div>
                            <h4 class="mb-3"><?php echo e(Str::limit($blog->title, 50)); ?></h4>
                            <p><?php echo Str::limit(strip_tags($blog->content), 100); ?></p>
                            <a class="text-uppercase" href="<?php echo e(route('blog', $blog->slug)); ?>">Read More <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <!-- Blog End -->

    <!-- Enquiry Modal -->
    <div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 15px;">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title text-white" id="enquiryModalLabel">
                        <i class="fa fa-envelope-open me-2"></i>Quick Enquiry
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <h4 class="text-primary">Join Vivekanand Defence Academy</h4>
                        <p class="text-muted small">Fill out the form below and we'll get back to you shortly.</p>
                    </div>
                    <form id="enquiryFormPopup" action="<?php echo e(route('query.submit')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="subject" value="Homepage Popup Enquiry">
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="text" name="name" class="form-control border-primary" id="f-name" placeholder="Full Name" required>
                                <label for="f-name">Full Name</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="email" name="email" class="form-control border-primary" id="f-email" placeholder="Email Address" required>
                                <label for="f-email">Email Address</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-floating">
                                <textarea name="msg" class="form-control border-primary" placeholder="Leave a message here" id="f-message" style="height: 100px" required></textarea>
                                <label for="f-message">Message / Any Query</label>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-3 rounded-pill shadow-sm fw-bold">
                                <i class="fa fa-paper-plane me-2"></i>SEND ENQUIRY
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Show modal after 2 seconds on page load
            setTimeout(function() {
                var modalEl = document.getElementById('enquiryModal');
                if(modalEl) {
                    var myModal = new bootstrap.Modal(modalEl);
                    myModal.show();
                }
            }, 2000);

            $('#enquiryFormPopup').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                let btn = form.find('button[type="submit"]');
                let btnText = btn.html();

                $.ajax({
                    url: form.attr('action'),
                    method: "POST",
                    data: form.serialize(),
                    beforeSend: function() {
                        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>SUBMITTING...');
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Thank you! Our team will contact you shortly.');
                        var modalInstance = bootstrap.Modal.getInstance(document.getElementById('enquiryModal'));
                        if(modalInstance) modalInstance.hide();
                        form[0].reset();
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

<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/front/index.blade.php ENDPATH**/ ?>