
<?php $__env->startSection('title','Seller Edit'); ?>
<?php $__env->startSection('content'); ?>
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Seller Edit</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.seller.index')); ?>">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.seller.update')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="name" value="<?php echo e($dataInfo->name); ?>" id="category_title" required placeholder="Type Seller Name"/>
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Shop Name</strong>
                                <input type="text" class="form-control custom-input" name="shop_name" value="<?php echo e($dataInfo->shop_name); ?>" id="slug" placeholder="Type Shop name Here"/>
                                <?php if($errors->has('shop_name')): ?>
                                    <span class="error"><?php echo e($errors->first('shop_name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Address</strong>
                                <textarea class="form-control custom-input" name="address" placeholder="Type Seller Addreess Title"><?php echo e($dataInfo->address); ?></textarea>
                                <?php if($errors->has('address')): ?>
                                    <span class="error"><?php echo e($errors->first('address')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Phone</strong>
                                <input type="number" class="form-control custom-input" name="phone" value="<?php echo e($dataInfo->phone); ?>" placeholder="Type Seller Phone number"/>
                                <?php if($errors->has('phone')): ?>
                                    <span class="error"><?php echo e($errors->first('phone')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Email</strong>
                                <input type="email" class="form-control custom-input" name="email" value="<?php echo e($dataInfo->email); ?>" placeholder="Type Seller Email Address"/>
                                <?php if($errors->has('email')): ?>
                                    <span class="error"><?php echo e($errors->first('email')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>NID</strong>
                                <input type="number" class="form-control custom-input" name="nid" value="<?php echo e($dataInfo->nid); ?>" placeholder="Type Seller NID number"/>
                                <?php if($errors->has('nid')): ?>
                                    <span class="error"><?php echo e($errors->first('nid')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Logo</strong>
                                <div>
                                    <input type="file" name="logo" class="form-control custom-input"  placeholder="Seller Logo">
                                    <?php if($errors->has('logo')): ?>
                                        <span class="error"><?php echo e($errors->first('logo')); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Trade License</strong>
                                <input type="file" name="trade_license" class="form-control custom-input"  placeholder="Seller Logo" >
                                <?php if($errors->has('trade_license')): ?>
                                    <span class="error"><?php echo e($errors->first('trade_license')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Password</strong>
                                <input type="password" class="form-control custom-input" name="password"  placeholder="Type Seller Password"/>
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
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
        </div> <!-- end row -->
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/seller/edit.blade.php ENDPATH**/ ?>