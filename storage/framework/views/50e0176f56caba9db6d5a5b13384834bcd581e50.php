<?php $__env->startSection('title', 'Admin Edit'); ?>
<?php $__env->startSection('content'); ?>


    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Admin Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.admin.index')); ?>"> <i data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form action="<?php echo e(route('admin.admin.update')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo e($dataInfo->id); ?>">
                            <div class="row">
                                <div class="col-6 form-group">
                                    <strong>First Name :</strong>
                                    <input type="text" name="first_name"
                                        value="<?php echo e(old('first_name', $dataInfo->first_name)); ?>" class="form-control"
                                        required>
                                </div>
                                <div class="col-6 form-group">
                                    <strong>Last Name :</strong>
                                    <input type="text" name="last_name"
                                        value="<?php echo e(old('last_name', $dataInfo->last_name)); ?>" class="form-control" required>
                                </div>
                                <div class="col-6 form-group">
                                    <strong>Email:</strong>
                                    <input type="email" name="email" value="<?php echo e(old('email', $dataInfo->email)); ?>"
                                        class="form-control" required>
                                </div>
                                <div class="col-6 form-group">
                                    <strong>Phone:</strong>
                                    <input type="text" name="phone" value="<?php echo e(old('phone', $dataInfo->phone)); ?>"
                                        class="form-control" required>
                                </div>
                                <div class="col-6 form-group">
                                    <strong>Role:</strong>
                                    <select class="form-control" name="role_id">
                                        <option value="">Choose A Role</option>
                                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($roleInfo->id); ?>"
                                                <?php echo e($dataInfo->role_id == $roleInfo->id ? 'selected' : ''); ?>>
                                                <?php echo e($roleInfo->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-6 form-group" style="display: none;">
                                    <strong>Password:</strong>
                                    <input type="password" name="password" class="form-control">
                                    <small class="text-muted">Leave blank if you don't want to change the password.</small>
                                </div>
                                <div class="col-4 form-group">
                                    <strong>Photo:</strong>
                                    <input type="file" name="photo" class="form-control">

                                </div>
                                <div class="col-2 form-group">
                                    <strong>Current Photo:</strong>
                                    <?php if($dataInfo->photo): ?>
                                        <img src="<?php echo e(asset($dataInfo->photo)); ?>" alt="Admin Photo" class="img-fluid"
                                            style="width: 50px; height: 50px;">
                                    <?php else: ?>
                                        <p>No photo available</p>
                                    <?php endif; ?>
                                </div>

                                <div class="col-6 form-group">
                                    <strong>Address:</strong>
                                    <textarea class="form-control" name="address"><?php echo e($dataInfo->address); ?></textarea>
                                </div>

                            </div>
                            <div class="col-12 d-flex flex-row-reverse">
                                <button type="submit" class="btn btn-primary">Update Admin</button>
                                <a href="<?php echo e(route('admin.admin.index')); ?>" class="btn btn-secondary mr-1">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/admin/edit.blade.php ENDPATH**/ ?>