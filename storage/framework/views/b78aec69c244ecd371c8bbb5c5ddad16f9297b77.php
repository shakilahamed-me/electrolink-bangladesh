
<?php $__env->startSection('description', 'Tools E-commerce'); ?>
<?php $__env->startSection('title', 'Tools'); ?>
<?php $__env->startSection('customer_content'); ?>
    <div class="dashboard_main_content">
        <div class="customer_panel_widget">
            <!-- add new product part start -->
            <div class="add_a_new_product">
                <div class="title">
                    <h4>Profile Details</h4>
                </div>
                <div class="add_product_widget mt-3">
                    <div class="add_product_form">

                        <form class="" id="ajax_form" action="<?php echo e(route('customer.profile.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <input type="hidden" name="id" value="<?php echo e($dataInfo->id ?? ''); ?>">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>Name </label>
                                        <input type="text" class="form-control custom-input" name="name"
                                            value="<?php echo e($dataInfo->name ?? ''); ?>" id="product_title" required
                                            placeholder="Name" />
                                        <?php if($errors->has('name')): ?>
                                            <span class="error"><?php echo e($errors->first('name')); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input_groups">
                                        <label>Phone </label>
                                        <input type="text" class="form-control custom-input" name="phone"
                                            value="<?php echo e($dataInfo->phone ?? ''); ?>" id="phone" placeholder="phone Here" />
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input_groups">
                                        <label>Email </label>
                                        <input type="email" class="form-control custom-input" name="email"
                                            value="<?php echo e($dataInfo->email ?? ''); ?>" id="email" placeholder="email Here" />
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input_groups">
                                        <label>Thumbnail</label>
                                        <input type="file" name="photo" class="form-control custom-input"
                                            placeholder="photo Image">
                                        <?php if($errors->has('photo')): ?>
                                            <span class="error"><?php echo e($errors->first('photo')); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input_groups">
                                        <label>Date of Birth</label>
                                        <input type="date" name="dob" class="form-control custom-input"
                                            value="<?php echo e($dataInfo->dob ?? ''); ?>" placeholder="Date of Birth" required>
                                        <?php if($errors->has('dob')): ?>
                                            <span class="error"><?php echo e($errors->first('dob')); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>


                                <?php if(!empty($dataInfo->address)): ?>
                                    <?php $__currentLoopData = $dataInfo->address; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <input type="hidden" name="address_id[]" value="<?php echo e($address->id); ?>">
                                        <div class="col-lg-12">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="input_groups">
                                                        <label>Address</label>
                                                        <textarea name="address[]" style="height: 135px;" class="form-control custom-input"><?php echo e($address->address); ?></textarea>
                                                        <?php if($errors->has('address')): ?>
                                                            <span class="error"><?php echo e($errors->first('address')); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="input_groups col-md-12">
                                                            <label>Address Type</label>
                                                            <select class="form-control custom-input" name="address_type[]"
                                                                required id="address_type">
                                                                <option value="">--Select Address Type--</option>
                                                                <option value="Delivery"
                                                                    <?php echo e($address->address_type == 'Delivery' ? 'selected' : ''); ?>>
                                                                    Delivery</option>
                                                                <option value="Billing"
                                                                    <?php echo e($address->address_type == 'Billing' ? 'selected' : ''); ?>>
                                                                    Billing</option>
                                                            </select>
                                                        </div>

                                                        <div class="input_groups col-md-12">
                                                            <label>Phone</label>
                                                            <input type="number" name="mobile[]"
                                                                class="form-control custom-input"
                                                                value="<?php echo e($address->phone ?? ''); ?>" placeholder="Phone"
                                                                required>
                                                            <?php if($errors->has('phone')): ?>
                                                                <span class="error"><?php echo e($errors->first('phone')); ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>

                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="input_groups">
                                                <label>Address</label>
                                                <textarea name="address[]" style="height: 135px;" class="form-control custom-input"></textarea>
                                                <?php if($errors->has('address')): ?>
                                                    <span class="error"><?php echo e($errors->first('address')); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="input_groups col-md-12">
                                                    <label>Address Type</label>
                                                    <select class="form-control custom-input" name="address_type[]"
                                                        id="address_type">
                                                        <option value="">--Select Address Type--</option>
                                                        <option value="Delivery">
                                                            Delivery</option>
                                                        <option value="Billing">
                                                            Billing</option>
                                                    </select>
                                                </div>

                                                <div class="input_groups col-md-12">
                                                    <label>Phone</label>
                                                    <input type="number" name="mobile[]"
                                                        class="form-control custom-input" value=""
                                                        placeholder="Phone" required>
                                                    <?php if($errors->has('phone')): ?>
                                                        <span class="error"><?php echo e($errors->first('phone')); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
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

<?php echo $__env->make('customers.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/customers/profile.blade.php ENDPATH**/ ?>