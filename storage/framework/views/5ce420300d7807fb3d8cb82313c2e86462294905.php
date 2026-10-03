
<?php $__env->startSection('description', 'Tools E-commerce'); ?>
<?php $__env->startSection('title', 'Tools'); ?>
<?php $__env->startSection('customer_content'); ?>
<div class="dashboard_main_content">
    <!-- statistics part -->
    <div class="content_widget_title">
      <h4>Statistics</h4>
    </div>
    <div class="statistics_widget">
      <div class="row">
        <div class="col-lg-4">
          <div class="statistics_widget_item">
            <div class="icon d-flex justify-content-center align-items-center">
              <div class="info">
                <i class="fa-solid fa-shopping-cart"></i>
                <div class="text">
                  <h3><?php echo e($totalOrders); ?></h3>
                  <h6>Orders</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="statistics_widget_item">
            <div class="icon d-flex justify-content-center align-items-center">
              <div class="info ">
                <i class="fa-solid fa-heart" style="color: rgb(255, 86, 36);"></i>
                <div class="text">
                    <h3><?php echo e($totalFavoriteProducts); ?></h3>
                  <h6>Favourites</h6>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>


  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customers.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/customers/dashboard.blade.php ENDPATH**/ ?>