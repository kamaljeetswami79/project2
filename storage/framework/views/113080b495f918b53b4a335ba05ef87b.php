<footer class="footer p-5 ">
    <div class="row align-items-center justify-content-lg-between ">
        <div class="col mb-lg-0 mb-4">
            <div class="copyright text-center text-m text-muted text-lg-start">
                Copyright
                © <?php echo e(date('Y')); ?>

                made with <i class="fa fa-heart"></i> for
                <a href="javascript:void(0)" class="text-secondary text-bold" target="_blank">Abbey Travels</a>
                for a better web.
            </div>
        </div>
        <!-- <div class="col-lg-6">
            <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                <li class="nav-item">
                    <a href="https://www.creative-tim.com" class="nav-link text-m text-muted" target="_blank">Creative
                        Tim</a>
                </li>
                <li class="nav-item">
                    <a href="https://www.updivision.com" class="nav-link text-m text-muted"
                        target="_blank">UPDIVISION</a>
                </li>
                <li class="nav-item">
                    <a href="https://www.creative-tim.com/presentation" class="nav-link text-m text-muted"
                        target="_blank">About Us</a>
                </li>
                <li class="nav-item">
                    <a href="https://www.creative-tim.com/blog" class="nav-link text-m text-muted"
                        target="_blank">Blog</a>
                </li>
                <li class="nav-item">
                    <a href="https://www.creative-tim.com/license" class="nav-link text-m pe-0 text-muted"
                        target="_blank">License</a>
                </li>
            </ul>
        </div> -->
    </div>
</footer>



<script>
    jQuery(document).ready(function($) {
        $(document).on('click', '.delete-button', function() {
            const model = $(this).data('model');
            const id = $(this).data('id');
            deleteItem(model, id);
        });

        <?php if(session('success')): ?>
            toastr.success("<?php echo e(session('success')); ?>", "Success", {
                "positionClass": "toast-bottom-right",
                "timeOut": "5000",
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

        // Character counter
        $('.char-count').each(function() {
            $(this).after('<small class="counter" style="display:none;color:gray;font-size:12px;"></small>');
        });

        $('.char-count').on('input', function() {
            let len = $(this).val().length;
            let counter = $(this).next('.counter');
            counter.text(len + ' characters');
            counter.show();
        });
    });

    const deleteUrlTemplate = "<?php echo e(route('delete.item', ['model' => '__model__', 'id' => '__id__'])); ?>";

    const deleteItem = (model, id) => {
        Swal.fire({
            title: 'Are you sure you want to delete?',
            text: "The item will be deleted permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes! Delete',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const deleteUrl = deleteUrlTemplate
                    .replace('__model__', model)
                    .replace('__id__', id);

                jQuery.ajax({
                    url: deleteUrl,
                    type: "DELETE",
                    data: {
                        _token: jQuery('meta[name="csrf-token"]').attr("content")
                    },
                    success: function(response) {
                        toastr.success(response.message, 'Success!', {
                            timeOut: 3000,
                        });
                        location.reload();
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText)
                        toastr.error('Something went wrong, please try again later', 'Error!', {
                            timeOut: 3000,
                        });
                    }
                });
            }
        });
    };
</script>

<script>
    class SimpleUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }

        upload() {
            return this.loader.file.then(file => {
                return new Promise((resolve, reject) => {

                    const formData = new FormData();
                    formData.append('upload', file);

                    fetch('/ckeditor/upload', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                            },
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.url) {
                                resolve({
                                    default: data.url
                                });
                            } else {
                                reject(data.error || 'Upload failed');
                            }
                        })
                        .catch(err => reject(err));
                });
            });
        }

        abort() {}
    }

    function SimpleUploadPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = loader => {
            return new SimpleUploadAdapter(loader);
        };
    }
</script>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/components/app/footer.blade.php ENDPATH**/ ?>