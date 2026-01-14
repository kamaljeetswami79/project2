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
        <div class="container py-4 px-5">
            <div class="row">
                <div class="col-12">
                     <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0">
                            <div class="d-sm-flex align-items-center">
                                <div>
                                    <h6 class="font-weight-semibold text-lg mb-0">Student List</h6>
                                    <p class="text-sm">Manage students</p>
                                </div>
                                <div class="ms-auto d-flex">
                                    <a href="<?php echo e(route('admin.add-student')); ?>" class="btn btn-sm btn-dark btn-icon d-flex align-items-center me-2">
                                        <span class="btn-inner--icon"><i class="fa fa-plus"></i></span>
                                        <span class="btn-inner--text ms-2">Add Student</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 py-0">
                            <div class="table-responsive p-3">
                                <table class="table align-items-center mb-0">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7">#</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Image</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Name</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Course</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Mobile</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7 ps-2">Email</th>
                                            <th class="text-center text-secondary text-xs font-weight-semibold opacity-7">Status</th>
                                            <th class="text-center text-secondary text-xs font-weight-semibold opacity-7">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm"><?php echo e($loop->iteration); ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if($item->image): ?>
                                                <img src="<?php echo e(asset($item->image)); ?>" alt="img" style="height: 50px; width: 50px; object-fit:cover; border-radius:50%;">
                                                <?php else: ?>
                                                <span class="badge bg-secondary">No Image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <p class="text-sm text-secondary mb-0 fw-bold"><?php echo e($item->name); ?></p>
                                                <small class="text-xs text-muted">Father: <?php echo e($item->father_name); ?></small>
                                            </td>
                                            <td>
                                                <p class="text-sm text-secondary mb-0"><?php echo e($item->course->title ?? 'N/A'); ?></p>
                                            </td>
                                            <td>
                                                <p class="text-sm text-secondary mb-0"><?php echo e($item->mobile); ?></p>
                                            </td>
                                            <td>
                                                <p class="text-sm text-secondary mb-0"><?php echo e($item->email ?? '-'); ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                 <div class="form-check form-switch justify-content-center">
                                                    <input class="form-check-input status-switch" type="checkbox" role="switch"
                                                        data-id="<?php echo e($item->id); ?>" <?php echo e($item->status ? 'checked' : ''); ?>

                                                        onchange="toggleStudentStatus(this, <?php echo e($item->id); ?>)">
                                                </div>
                                            </td>
                                            <td class="align-middle text-center">
                                                <a href="<?php echo e(route('admin.add-student', base64_encode($item->id))); ?>" class="text-secondary font-weight-bold text-xs me-2">
                                                    Edit
                                                </a>
                                                 <a href="javascript:;" class="text-danger font-weight-bold text-xs"
                                                    onclick="deleteStudent(<?php echo e($item->id); ?>)">
                                                    Delete
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (isset($component)) { $__componentOriginalf09be65b7603473fd0d1ba7668ac812d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf09be65b7603473fd0d1ba7668ac812d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app.footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf09be65b7603473fd0d1ba7668ac812d)): ?>
<?php $attributes = $__attributesOriginalf09be65b7603473fd0d1ba7668ac812d; ?>
<?php unset($__attributesOriginalf09be65b7603473fd0d1ba7668ac812d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf09be65b7603473fd0d1ba7668ac812d)): ?>
<?php $component = $__componentOriginalf09be65b7603473fd0d1ba7668ac812d; ?>
<?php unset($__componentOriginalf09be65b7603473fd0d1ba7668ac812d); ?>
<?php endif; ?>
        </div>
    </main>
    <?php $__env->startPush('scripts'); ?>
    <script>
        function toggleStudentStatus(element, id) {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch('<?php echo e(route("admin.student.status")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'id=' + id + '&_token=' + token
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    if (typeof toastr !== 'undefined') toastr.success(data.message);
                } else {
                    if (typeof toastr !== 'undefined') toastr.error(data.message);
                    element.checked = !element.checked;
                }
            })
            .catch(error => {
                element.checked = !element.checked;
                if (typeof toastr !== 'undefined') toastr.error('Error occurred');
            });
        }

        function deleteStudent(id) {
             if(confirm('Are you sure you want to delete this student and all their fee records?')) {
                 $.ajax({
                    url: '<?php echo e(route("admin.delete-student")); ?>',
                    method: 'POST',
                    data: {
                        id: id,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    success: function(response) {
                         if(response.status) {
                             toastr.success(response.message);
                             setTimeout(() => location.reload(), 1000);
                         } else {
                             toastr.error(response.message);
                         }
                    },
                    error: function(err) {
                        toastr.error('Error deleting student');
                    }
                });
             }
        }
    </script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/website/vivekanand/resources/views/admin/student/index.blade.php ENDPATH**/ ?>