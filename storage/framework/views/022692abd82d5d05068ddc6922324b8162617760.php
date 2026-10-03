<div class="dashboard_top_header">
    <div class="row">
      
      <div class="col-lg-4 col-md-6 align-self-center">
        <div class="dashboard_title">
          <h3>My Pannel!</h3>
        </div>
      </div>
      <div class="col-lg-8 col-md-6 align-self-center">
        <div class="profile_widget">
          <div class="info_box" style="width: 100%">
            <div class="image_wrapper d-flex align-items-center" style="float: right;">
              <div class="text px-2">
                <h3><?php echo e(auth('customer')->user()->name??''); ?> <i class="fa-solid fa-sort-down"></i></h3>
              </div>
              <div class="img">
                <img src="<?php echo e(auth('customer')->user()->photo??userPhoto()); ?>" alt="profile" class="w-100">
              </div>
            </div>
            <div class="hover_dropdown_menu shadow" style="margin-top: 60px;">
              <ul class="list-unstyled">
                <li><a href="<?php echo e(route('customer.profile.details')); ?>"><i class="fa-solid fa-user"></i> Profile</a></li>
                <li><a href="<?php echo e(route('customer.profile.details')); ?>"><i class="fa-regular fa-pen-to-square"></i> Edit Profile</a></li>
                <li><a href="<?php echo e(route('customer.profile.change.password')); ?>"><i class="fa-regular fa-pen-to-square"></i> Change Password</a></li>
                <li><a href="<?php echo e(route('customer.logout')); ?>"><i class="fa-solid fa-right-from-bracket"></i> Log out</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php /**PATH /home/uniqtahg/public_html/resources/views/customers/layouts/header.blade.php ENDPATH**/ ?>