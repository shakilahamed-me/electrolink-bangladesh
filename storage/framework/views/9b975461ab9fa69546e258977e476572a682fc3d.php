<?php $__env->startSection('title', 'Order Status Edit'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Order Status Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.orderStatus.index')); ?>"> <i data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form"
                            action="<?php echo e(route('admin.orderStatus.update', ['id' => $dataInfo->id])); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id" />

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Office Label</strong>
                                <input type="text" class="form-control custom-input" name="office_label"
                                    value="<?php echo e($dataInfo->office_label); ?>" id="name"
                                    placeholder="Type Order Status Name" />
                                <?php if($errors->has('office_label')): ?>
                                    <span class="error"><?php echo e($errors->first('office_label')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Customer Label</strong>
                                <input type="text" class="form-control custom-input" name="customer_label"
                                    value="<?php echo e($dataInfo->customer_label); ?>" id="name"
                                    placeholder="Type Order Status Name" />
                                <?php if($errors->has('customer_label')): ?>
                                    <span class="error"><?php echo e($errors->first('customer_label')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Backgrund Color</strong>
                                <input type="color" class="form-control custom-input" name="bg_color"
                                    value="<?php echo e($dataInfo->bg_color); ?>" id="name" placeholder="Type Order Status Name" />
                                <?php if($errors->has('bg_color')): ?>
                                    <span class="error"><?php echo e($errors->first('bg_color')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Font Color</strong>
                                <input type="color" class="form-control custom-input" name="font_color"
                                    value="<?php echo e($dataInfo->font_color); ?>" id="name"
                                    placeholder="Type Order Status Name" />
                                <?php if($errors->has('font_color')): ?>
                                    <span class="error"><?php echo e($errors->first('font_color')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Paid</strong>
                                <select class="form-control custom-input" name="is_paid" id="is_paid">
                                    <option value="">--Select A paid--</option>
                                    <option value="No" <?php echo e($dataInfo->is_paid == 'No' ? 'selected' : ''); ?>>No</option>
                                    <option value="Yes" <?php echo e($dataInfo->is_paid == 'Yes' ? 'selected' : ''); ?>>Yes</option>
                                </select>
                            </div>


                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Cash On</strong>
                                <select class="form-control custom-input" name="is_cash_on" id="is_cash_on">
                                    <option value="">--Select A Cash On--</option>
                                    <option value="No" <?php echo e($dataInfo->is_cash_on == 'No' ? 'selected' : ''); ?>>No</option>
                                    <option value="Yes" <?php echo e($dataInfo->is_cash_on == 'Yes' ? 'selected' : ''); ?>>Yes
                                    </option>
                                </select>
                            </div>


                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Cancel</strong>
                                <select class="form-control custom-input" name="is_cancel" id="is_cancel">
                                    <option value="">--Select A Cancel--</option>
                                    <option value="No" <?php echo e($dataInfo->is_cancel == 'No' ? 'selected' : ''); ?>>No</option>
                                    <option value="Yes" <?php echo e($dataInfo->is_cancel == 'Yes' ? 'selected' : ''); ?>>Yes
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Delivered</strong>
                                <select class="form-control custom-input" name="is_delivered" id="is_delivered">
                                    <option value="">--Select A Delivered--</option>
                                    <option value="No" <?php echo e($dataInfo->is_delivered == 'No' ? 'selected' : ''); ?>>No
                                    </option>
                                    <option value="Yes" <?php echo e($dataInfo->is_delivered == 'Yes' ? 'selected' : ''); ?>>Yes
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Processing</strong>
                                <select class="form-control custom-input" name="is_processing" id="is_processing">
                                    <option value="">--Select A Processing--</option>
                                    <option value="No" <?php echo e($dataInfo->is_processing == 'No' ? 'selected' : ''); ?>>No
                                    </option>
                                    <option value="Yes" <?php echo e($dataInfo->is_processing == 'Yes' ? 'selected' : ''); ?>>Yes
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Shipping</strong>
                                <select class="form-control custom-input" name="is_shipping" id="is_shipping">
                                    <option value="">--Select A Shipping--</option>
                                    <option value="No" <?php echo e($dataInfo->is_shipping == 'No' ? 'selected' : ''); ?>>No
                                    </option>
                                    <option value="Yes" <?php echo e($dataInfo->is_shipping == 'Yes' ? 'selected' : ''); ?>>Yes
                                    </option>
                                </select>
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
<?php $__env->startPush('js'); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/orderStatus/edit.blade.php ENDPATH**/ ?>