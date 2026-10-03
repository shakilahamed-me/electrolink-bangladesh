
  <div class="dashboard_left_menu" style="min-height: auto;">
    <ul class="list-unstyled">
        <li class="<?php echo e(isActiveUrl('customer.dashboard')?'active':''); ?>">
            <a href="<?php echo e(route('customer.dashboard')); ?>">Dashboard</a>
        </li>
        <li class="<?php echo e(isActiveUrl('customer.orders')?'active':''); ?>">
          <a href="<?php echo e(route('customer.orders')); ?>">My Order History</a>
      </li>

    </ul>

  </div>
<?php /**PATH /home/uniqtahg/public_html/resources/views/customers/layouts/sidemenu.blade.php ENDPATH**/ ?>