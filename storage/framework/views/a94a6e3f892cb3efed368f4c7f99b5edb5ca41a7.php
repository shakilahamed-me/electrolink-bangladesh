
<?php $__env->startSection('description', 'Tools E-commerce'); ?>
<?php $__env->startSection('title', 'Tools'); ?>
<?php $__env->startSection('seller_content'); ?>

<?php $__env->startPush('css'); ?>
<style>
  .pagination {
    margin-top: 0px;
  }

</style>
<?php $__env->stopPush(); ?>
<div class="dashboard_main_content">

  <div class="dashboard_main_content">
    <div class="all_order_and_search">
      <div class="row">
        <div class="col-lg-8 align-self-center">
          <div class="title">
            <h4>All Orders</h4>
          </div>
        </div>
        <div class="col-lg-4 align-self-center">
          <div class="search text-end">
            <form action="#">
              <div class="input_groups position-relative">
                <input type="text" placeholder="Search">
                <button type="submit" class="position-absolute">Search</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <hr class="my-4">
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Orders Status Update</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="<?php echo e(route('seller.order.status.update')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
              <div class="row">
                <input type="hidden" name="order_id" id="order_id" value="2">
                <div class="mb-12">
                  <label for="exampleFormControlInput1" class="form-label">Orders Status Update</label>
                  <select class="form-control custom-input" name="status" id="exampleFormControlInput1">
                    <option value="">--Select Status--</option>
                    <?php $__currentLoopData = $orderStatusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orderStatus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($orderStatus->id); ?>"><?php echo e($orderStatus->office_label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>

              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="order_table_widget table-responsive mt-4">
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th class="text-center">#</th>
            <th>Order No</th>
            <th>Order Date</th>
            <th>Customer Name</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <!-- table collapse one -->
        <?php $__currentLoopData = $orderList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$orderInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td class="text-center"><?php echo e($orderList->firstItem() + $key); ?></td>
          <td><?php echo e($orderInfo->order_no); ?></td>
          <td><?php echo e($orderInfo->order_date); ?></td>
          <td><?php echo e($orderInfo->customerInfo?->name); ?></td>
          <td class="text-end"><?php echo e($orderInfo->product_price??''); ?></td>
          <td class="text-center">
            <button type="button" class="btn btn-info btn-sm" onclick="statusButton(<?php echo e($orderInfo->id); ?>)" data-bs-toggle="modal" data-bs-target="#exampleModal">
              <?php echo e($orderInfo->status); ?>

            </button>
          </td>
          <td class="text-center">
            <a href="<?php echo e(route('admin.order.invoice.print',['order_no'=>$orderInfo->order_no])); ?>" class="btn btn-sm btn-primary" title="Print Invoice">
              <i class="fa fa-print"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


        


      </table>

      <tfoot>
        <tr>
          <td colspan="8" class="text-right">
            <?php echo $orderList->links('pagination::bootstrap-5'); ?>

          </td>
        </tr>
      </tfoot>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('sellers.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/order/order_list.blade.php ENDPATH**/ ?>