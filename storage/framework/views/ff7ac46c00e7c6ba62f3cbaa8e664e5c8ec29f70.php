<?php $__env->startSection('title', 'User Profile'); ?>
<?php $__env->startPush('css'); ?>
    <style>
        .table th,
        .table td {
            padding: 0.2rem 0.2rem;
            !important;
        }

        .img-fluid {
            max-width: 280px;
            height: auto;
            border-radius: 10px;
            border: 1px solid #405189;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="row match-height">


                <div class="col-xl-8 col-md-8 col-12">
                    <div class="card-body">
                        <form id="ajax_form" action="<?php echo e(route('admin.profile.update')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <h2>Profile Information</h2>
                                </div>

                            </div>

                            <div class="row mt-1" id="profileData">
                                <div class="col-md-6 form-group">
                                    <strong>First Name:</strong>
                                    <input type="text" name="first_name" placeholder="Enter first name"
                                        class="form-control custom-input" value="<?php echo e(auth('admin')->user()->first_name); ?>"
                                        readonly>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Last Name:</strong>
                                    <input type="text" name="last_name" placeholder="Enter last name"
                                        class="form-control custom-input" value="<?php echo e(auth('admin')->user()->last_name); ?>"
                                        readonly>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Phone:</strong>
                                    <input type="text" name="phone" placeholder="Enter phone number"
                                        class="form-control custom-input" value="<?php echo e(auth('admin')->user()->phone); ?>"
                                        readonly>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Email:</strong>
                                    <input type="email" name="email" placeholder="Enter email address"
                                        class="form-control custom-input" value="<?php echo e(auth('admin')->user()->email); ?>"
                                        readonly>
                                    <span class="text-danger"></span>
                                </div>
                                <div class="col-md-12 form-group">
                                    <strong>Address:</strong>
                                    <textarea class="form-control custom-input" name="address" rows="3" readonly><?php echo e(auth('admin')->user()->address ?? 'Update your address'); ?></textarea>
                                    <span class="text-danger"></span>
                                </div>

                                <div class="col-md-12 profile-actions" style="text-align: right;">
                                    <button type="button" class="btn btn-primary" id="eidtProfile">
                                        <i data-feather="edit-2" class="me-50"></i> Edit Profile
                                    </button>
                                    <button type="submit" class="btn btn-primary" style="display: none;" id="save-btn">
                                        <i data-feather="save" class="me-50"></i> Update Profile
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-4 col-md-4 col-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <img src="<?php echo e(auth('admin')->user()->photo); ?>" class="mb-3 img-fluid" alt="User Avatar"
                                onerror="this.onerror=null;this.src='https://thinksport.com.au/wp-content/uploads/2020/01/avatar-.jpg';">
                            <form id="profileAvater" action="<?php echo e(route('admin.profile.update.avater')); ?>" method="POST"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input id="upload" name="photo" hidden type="file" accept="image/*" />
                                <label for="upload" class="btn btn-primary waves-effect waves-float waves-light col-12"
                                    tabindex="0">
                                    <i data-feather="upload" class="me-50"></i> Upload New Photo
                                </label>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
    <script>
        $("#eidtProfile").click(function() {
            $("#profileData textarea").attr("readonly", false);
            $("#profileData input").attr("readonly", false);
            $('#save-btn').show();
            $('#eidtProfile').hide();
        });

        $("#save-btn").click(function() {
            $("#profileData textarea").attr("readonly", true);
            $("#profileData input").attr("readonly", true);
            $('#eidtProfile').hide();
        });

        $("#upload").change(function() {
            $("#profileAvater").submit();
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/admin/profile.blade.php ENDPATH**/ ?>