<?php $__env->startSection('title', 'Admin Create'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Admin Create</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.admin.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.admin.store')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <div class="col-6 form-group">
                                <strong>First Name :</strong>
                                <input type="text" name="first_name" placeholder="First Name"
                                    class="form-control custom-input" required>
                                <span style="color:red"></span>
                            </div>
                            <div class="col-6 form-group">
                                <strong>Last Name:</strong>
                                <input type="text" name="last_name" placeholder="Last Name"
                                    class="form-control custom-input" required>
                                <span style="color:red"></span>
                            </div>
                              <div class="col-6 form-group">
                                <strong>Photo:</strong>
                                <input type="file" name="photo"class="form-control">
                                <span style="color:red"></span>
                            </div>
                            <div class="col-6 form-group">
                                <strong>Email:</strong>
                                <input type="email" name="email" placeholder="Enter Your Email" class="form-control custom-input"
                                    required>
                                <span style="color:red"></span>
                            </div>
                            <div class="col-6 form-group">
                                <strong>Phone:</strong>
                                <input type="text" name="phone" placeholder="Enter Your Phone" class="form-control custom-input"
                                    required>
                                <span style="color:red"></span>
                            </div>
                            <div class="col-6 form-group">
                                <strong>Role:</strong>
                                <select class="form-control custom-input" name="role_id">
                                    <option value="">Choose A Role</option>
                                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $roleInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($roleInfo->id); ?>"><?php echo e($roleInfo->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-6 form-group">
                                <strong>Password:</strong>
                                <input type="password" name="password" placeholder="Password"
                                    class="form-control custom-input">
                                <span style="color:red"></span>
                            </div>

                            <div class="col-6 form-group">
                                <strong>Address:</strong>
                                <textarea class="form-control custom-input" placeholder="Address" name="address"></textarea>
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

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/admin/create.blade.php ENDPATH**/ ?>