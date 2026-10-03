
<?php $__env->startSection('description', 'Tools E-commerce'); ?>
<?php $__env->startSection('title', 'Tools'); ?>
<?php $__env->startSection('customer_content'); ?>
    <div class="dashboard_main_content">
        <div class="customer_panel_widget">
            <!-- add new product part start -->
            <div class="add_a_new_product">
                <div class="title">
                    <h4>Password Change</h4>
                </div>
                <div class="add_product_widget mt-3">
                    <div class="add_product_form">

                        <form class="" id="ajax_form" action="<?php echo e(route('customer.profile.change.password.update')); ?>"
                            method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <input type="hidden" name="id" value="<?php echo e($dataInfo->id ?? ''); ?>">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>Current Password : </label>
                                        <input type="password" class="form-control custom-input" name="current_password" value=""
                                            required placeholder="Current Password" />
                                        <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="error"><?php echo e($message); ?></span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>New Password : </label>
                                        <input type="password" class="form-control custom-input" name="password"
                                            value="" id="product_title" required
                                            placeholder="New Password" />
                                        <?php if($errors->has('password')): ?>
                                            <span class="error"><?php echo e($errors->first('password')); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>Confirm Password : </label>
                                        <input type="password" class="form-control custom-input" name="password_confirmation"
                                            value="" id="product_title" required
                                            placeholder="Confirm Password" />
                                        <?php if($errors->has('password_confirmation')): ?>
                                            <span class="error"><?php echo e($errors->first('password_confirmation')); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <button id="submit-btn" type="submit" class="submit_btn"> Update </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('customers.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/customers/changePassword.blade.php ENDPATH**/ ?>