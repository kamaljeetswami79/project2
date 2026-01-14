<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Vivekanand Defence Academy, Sikar</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="<?php echo e(asset('front/img/favicon.ico')); ?>" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?php echo e(asset('front/css/bootstrap.min.css')); ?>" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?php echo e(asset('front/lib/animate/animate.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('front/lib/owlcarousel/assets/owl.carousel.min.css')); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- Template Stylesheet -->
    <link href="<?php echo e(asset('front/css/style.css')); ?>" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <?php echo $__env->make('front.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->make('front.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="<?php echo e(asset('front/lib/wow/wow.min.js')); ?>"></script>
    <script src="<?php echo e(asset('front/lib/easing/easing.min.js')); ?>"></script>
    <script src="<?php echo e(asset('front/lib/waypoints/waypoints.min.js')); ?>"></script>
    <script src="<?php echo e(asset('front/lib/owlcarousel/owl.carousel.min.js')); ?>"></script>

    <!-- Bootstrap bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Template Javascript -->
    <script src="<?php echo e(asset('front/js/main.js')); ?>"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script>
        <?php if(session('success')): ?>
            toastr.success("<?php echo e(session('success')); ?>", "Success", {
                "positionClass": "toast-bottom-right", // or "toast-bottom-right", etc.
                "timeOut": "5000", // 5 seconds
            });
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                toastr.error("<?php echo e($error); ?>", "Error", {
                    "positionClass": "toast-bottom-right",
                    "timeOut": "5000",
                });
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
        <?php if($errors->has('msg')): ?>
            toastr.error(<?php echo json_encode($errors->first('msg'), 15, 512) ?>, 'Slow down');
        <?php endif; ?>

        $(document).ready(function() {

            $('#contactSubmit').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let formData = new FormData(this);

                $.ajax({
                    url: form.attr('action'),
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        form.find('button').text('Sending...').prop('disabled', true);
                    },
                    success: function(response) {
                        // console.log(response);

                        // Reset form & captcha
                        form[0].reset();
                        if (response.captcha) {
                            grecaptcha.reset();
                        }

                        // alert(response.message ?? 'Query submitted successfully');

                        toastr.success(response.message ?? 'Query submitted successfully',
                            "Success", {
                                "positionClass": "toast-bottom-right", // or "toast-bottom-right", etc.
                                "timeOut": "5000", // 5 seconds
                            });

                    },
                    error: function(xhr) {
                        form.find('button').text('Send').prop('disabled', false);

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let msg = Object.values(errors).map(e => e[0]).join("\n");
                            toastr.error(msg, "Error", {
                                "positionClass": "toast-bottom-right",
                                "timeOut": "5000",
                            });
                        } else {
                            toastr.error("Something went wrong", "Error", {
                                "positionClass": "toast-bottom-right",
                                "timeOut": "5000",
                            });
                        }

                    },
                    complete: function() {
                        form.find('button').text('Send').prop('disabled', false);
                    }
                });

            });

        });
    </script>
</body>

</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/front/layouts/app.blade.php ENDPATH**/ ?>