<?php $__env->startSection('title', 'Module Edit'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Module Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.module.index')); ?>"> <i data-feather="list"></i> List View</a>
                </div>
            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.module.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <input type="hidden" name="id" value="<?php echo e($dataInfo->id); ?>">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Parent Module:</strong>
                                <select class="form-control custom-input" name="parent_id">
                                    <option value="">Choose A Module</option>
                                    <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($module->id); ?>"
                                            <?php echo e($dataInfo->parent_id == $module->id ? 'selected' : ''); ?>><?php echo e($module->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Module Name:</strong>
                                <input type="text" name="name" placeholder="Module Name"
                                    class="form-control custom-input" value="<?php echo e($dataInfo->name); ?>" required>
                                <span style="color:red"></span>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Route Name :</strong>
                                <select class="form-control custom-input" name="route">
                                    <option value="">-- Select A Route Name -- </option>
                                    <?php $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($route['name']); ?>"
                                            <?php echo e($route['name'] == $dataInfo->route ? 'selected' : ''); ?>><?php echo e($route['name']); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Icon Name:</strong>
                                <select class="form-control custom-input" name="icon">
                                    <option value="">-- Select An Icon-- </option>
                                    <?php $__currentLoopData = $icons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $icon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($key); ?>"
                                            <?php echo e($key == $dataInfo->icon ? 'selected' : ''); ?>>
                                            <?php echo e($key); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>


                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting:</strong>
                                <input type="number" value="<?php echo e($dataInfo->sorting); ?>" name="sorting"
                                    placeholder="Serial Number" class="form-control custom-input">
                                <span style="color:red"></span>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Save
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/module/edit.blade.php ENDPATH**/ ?>