<?php $__env->startSection('title', 'Customer Edit'); ?>
<?php $__env->startSection('content'); ?>
    
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Customer Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.customer.index')); ?>"> <i data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form"
                            action="<?php echo e(route('admin.customer.update', ['id' => $dataInfo->id])); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name"
                                    value="<?php echo e($dataInfo->name); ?>" id="customer_title" required
                                    placeholder="Type Customer Name" />
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-grou">
                                <strong>Email</strong>
                                <input type="email" class="form-control custom-input" name="email"
                                    value="<?php echo e($dataInfo->email); ?>" id="email" placeholder="Type Customer Email Here" />
                                <?php if($errors->has('email')): ?>
                                    <span class="error"><?php echo e($errors->first('email')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Phone</strong>
                                <input type="number" class="form-control custom-input" name="phone"
                                    value="<?php echo e($dataInfo->phone); ?>" id="phone" placeholder="Type Phone Number" />
                                <?php if($errors->has('phone')): ?>
                                    <span class="error"><?php echo e($errors->first('phone')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group input-with-post-icon datepicker"
                                id="date-picker-example">
                                <strong>Date of Birth</strong>
                                <input type="date" name="dob" value="<?php echo e($dataInfo->dob); ?>" placeholder="Choose Date"
                                    class="form-control custom-input" id="datepicker">
                                <?php if($errors->has('dob')): ?>
                                    <span class="dob"><?php echo e($errors->first('dob')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Image</strong>
                                <input type="file" name="photo" class="form-control custom-input"
                                    placeholder="Customer Image">
                                <?php if($errors->has('photo')): ?>
                                    <span class="error"><?php echo e($errors->first('photo')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Password</strong>
                                <input type="password" class="form-control custom-input" name="password"
                                    value="<?php echo e($dataInfo->password); ?>" id="password" placeholder="Type password">
                                <?php if($errors->has('password')): ?>
                                    <span class="error"><?php echo e($errors->first('password')); ?></span>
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
        </div> <!-- end row -->
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script type="text/javascript">
        $(function() {
            $('.datepicker').datepicker({
                language: "es",
                autoclose: true,
                format: "dd/mm/yyyy"
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/customer/edit.blade.php ENDPATH**/ ?>