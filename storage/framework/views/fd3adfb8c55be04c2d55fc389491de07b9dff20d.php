<?php $__env->startSection('title', 'Edit Account'); ?>
<?php $__env->startSection('content'); ?>

<div class="content-body">
    <div class="card">
    <div class="page-header">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Edit Account</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm" href="<?php echo e(route('admin.account.index')); ?>"> <i data-feather="list"></i> List View</a>
        </div>
    </div>
    <div class="row" id="basic-table">
            <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.account.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Holder Name</strong>
                                <input type="hidden" name="id" value="<?php echo e($dataInfo->id); ?>">
                                <input type="text" class="form-control custom-input" name="account_holder_name" required
                                    value="<?php echo e(old('account_holder_name',  $dataInfo->account_holder_name)); ?>" />
                                <?php if($errors->has('account_holder_name')): ?>
                                    <span class="error"><?php echo e($errors->first('account_holder_name')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Number</strong>
                                <input type="text" required class="form-control custom-input" name="account_number"
                                    value="<?php echo e(old('account_number',  $dataInfo->account_number)); ?>" />
                                <?php if($errors->has('account_number')): ?>
                                    <span class="error"><?php echo e($errors->first('account_number')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Branch</strong>
                                <input type="text" required class="form-control custom-input" name="branch"
                                    value="<?php echo e(old('branch',  $dataInfo->branch)); ?>" />
                                <?php if($errors->has('branch')): ?>
                                    <span class="error"><?php echo e($errors->first('branch')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Routing Number</strong>
                                <input type="text" required class="form-control custom-input" name="routing_number"
                                    value="<?php echo e(old('routing_number',  $dataInfo->routing_number)); ?>" />
                                <?php if($errors->has('routing_number')): ?>
                                    <span class="error"><?php echo e($errors->first('routing_number')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Type</strong>
                                <select class="form-control custom-input" name="account_type" required>
                                    <option value="">-- Select an Account Type --</option>
                                    <?php $__currentLoopData = $accountTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $accountType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($accountType); ?>" <?php echo e(old('account_type',  $dataInfo->account_type) === $accountType ? 'selected' : ''); ?>>
                                            <?php echo e($accountType); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php if($errors->has('account_type')): ?>
                                    <span class="error"><?php echo e($errors->first('account_type')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>User Type</strong>
                                <select class="form-control custom-input" name="user_type">
                                    <option value="Admin" <?php echo e(old('user_type',  $dataInfo->user_type) === 'Admin' ? 'selected' : ''); ?>>Admin</option>
                                    <option value="Customer" <?php echo e(old('user_type',  $dataInfo->user_type) === 'Customer' ? 'selected' : ''); ?>>Customer</option>
                                </select>
                                <?php if($errors->has('user_type')): ?>
                                    <span class="error"><?php echo e($errors->first('user_type')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/accounts/edit.blade.php ENDPATH**/ ?>