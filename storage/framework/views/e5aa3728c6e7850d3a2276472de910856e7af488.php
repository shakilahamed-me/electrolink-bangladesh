
<?php $__env->startSection('title', 'Thana Edit'); ?>
<?php $__env->startSection('content'); ?>
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Thana Edit</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.thana.index')); ?>">List View</a>
        </div>
    </div>
    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.thana.update', ['id' => $dataInfo->id])); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>District Name</strong>
                                <select class="" name="district_id"  id="">
                                    <option value="">--Select Country--</option>
                                    <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($district->id); ?>" <?php echo e($district->id == $dataInfo->id ? 'selected' : ''); ?> ><?php echo e($district->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Thana Name</strong>
                                <input type="text" class="form-control custom-input" name="name" value="<?php echo e($dataInfo->name); ?>" required placeholder="Type Thana Name"/>
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Thana Name (Bangla)</strong>
                                <input type="text" class="form-control custom-input" name="bn_name" value="<?php echo e($dataInfo->bn_name); ?>" required placeholder="Type Thana Name (Bangla)"/>
                                <?php if($errors->has('bn_name')): ?>
                                    <span class="error"><?php echo e($errors->first('bn_name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Thana Url</strong>
                                <input type="url" class="form-control custom-input" name="url" value="<?php echo e($dataInfo->url); ?>" required placeholder="Type Thana Url"/>
                                <?php if($errors->has('url')): ?>
                                    <span class="error"><?php echo e($errors->first('url')); ?></span>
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

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/thana/edit.blade.php ENDPATH**/ ?>