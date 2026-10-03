<?php $__env->startSection('title', 'Account Create'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Account Create</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm" href="<?php echo e(route('admin.account.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.account.store')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Holder Name</strong>
                                <input type="text" class="form-control custom-input" name="account_holder_name" required
                                    placeholder="Type Account Holder Name" />
                                <?php if($errors->has('account_holder_name')): ?>
                                    <span class="error"><?php echo e($errors->first('account_holder_name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Number</strong>
                                <input type="text" required class="form-control custom-input" name="account_number"
                                    placeholder="Account Number" />
                                <?php if($errors->has('account_number')): ?>
                                    <span class="error"><?php echo e($errors->first('account_number')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Branch</strong>
                                <input type="text" required class="form-control custom-input" name="branch"
                                    placeholder="Branch" />
                                <?php if($errors->has('branch')): ?>
                                    <span class="error"><?php echo e($errors->first('branch')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Routing Number</strong>
                                <input type="text" required class="form-control custom-input" name="routing_number"
                                    placeholder="Routing Number" />
                                <?php if($errors->has('routing_number')): ?>
                                    <span class="error"><?php echo e($errors->first('routing_number')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Balance</strong>
                                <input type="number" step="0.01" required class="form-control custom-input"
                                    name="balance" placeholder="Balance" />
                                <?php if($errors->has('balance')): ?>
                                    <span class="error"><?php echo e($errors->first('balance')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Opening Balance</strong>
                                <input type="number" step="0.01" required class="form-control custom-input"
                                    name="opening_balance" placeholder="Opening Balance" />
                                <?php if($errors->has('opening_balance')): ?>
                                    <span class="error"><?php echo e($errors->first('opening_balance')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Type</strong>
                                <select class="form-control custom-input" name="account_type" required>
                                    <option value="">-- Select an Account Type--</option>
                                    <?php $__currentLoopData = $accountTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $accountType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($accountType); ?>"><?php echo e($accountType); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php if($errors->has('account_type')): ?>
                                    <span class="error"><?php echo e($errors->first('account_type')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>User Type</strong>
                                <select class="form-control custom-input" name="user_type">
                                    <option value="Admin">Admin</option>
                                    <option value="Customer">Customer</option>
                                </select>
                                <?php if($errors->has('user_type')): ?>
                                    <span class="error"><?php echo e($errors->first('user_type')); ?></span>
                                <?php endif; ?>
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
            </div> <!-- end col -->
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/accounts/create.blade.php ENDPATH**/ ?>