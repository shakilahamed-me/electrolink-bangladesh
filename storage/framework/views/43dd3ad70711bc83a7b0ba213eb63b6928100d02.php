
<?php $__env->startSection('title','Order List'); ?>
<?php $__env->startSection('content'); ?>
<div class="dashboard_main_content">

  <div class="dashboard_main_content">
    <div class="all_order_and_search">
      <div class="row">
        <div class="col-lg-8 align-self-center">
          <div class="title">
            <h3>All Orders</h3>
          </div>
        </div>
        <div class="col-lg-4 align-self-center">
          <div class="search text-end">
            <form action="#">
              <div class="input_groups position-relative">
                <input type="text" class="form-control sm" placeholder="Search">
                
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <hr class=" ">
 
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h2 class="modal-title" id="staticBackdropLabel">Order Status Update</h2>
            <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form id="ajax_form"  action="<?php echo e(route('admin.order.status.update')); ?>" method="POST">
          <div class="modal-body">
              <?php echo csrf_field(); ?> 
                <div class="row">
                  <input type="hidden" name="order_id" id="order_id" value="">
                  <div class="col-md-6 mb-2">
                    <label for="exampleFormControlInput1" class="form-label">Orders Status Update</label>
                    <select class="form-control custom-input" name="status" id="exampleFormControlInput1">
                      <option value="">--Select Status--</option>
                      <?php $__currentLoopData = $orderStatusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orderStatus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($orderStatus->id); ?>"><?php echo e($orderStatus->office_label); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                  </div>
                  <div class="col-md-6 mb-2">
                    <label for="exampleFormControlInput1" class="form-label">Url</label> 
                    <input class="form-control custom-input" name="track_url"  type="text">
                  </div>
                  <div class="col-md-12 mb-2">
                    <label for="exampleFormControlInput1" class="form-label">Note</label> 
                    <textarea class="form-control custom-input" name="note"></textarea>
                  </div> 
                </div> 

                <div class="order_table_widget table-responsive">
                  <table class="table table-bordered">
                    <thead class="table-dark">
                      <tr>
                        <th class="text-center">#</th>
                        <th>Order No</th>
                        <th>Order Date</th>
                        <th>Customer Name</th>
                      </tr>
                    </thead>
                    <?php
                        $key =  0;
                    ?>
                    <!-- table collapse one -->
                    <?php $__currentLoopData = $orderList[$key]->getAllStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$orderInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td class="text-center"><?php echo e($orderList->getAllStatus->firstItem() + $k); ?></td>
                      <td><?php echo e($orderInfo->id); ?></td>
                      <td><?php echo e($orderInfo->id); ?></td>  
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
            
            
                  </table>
             
                </div>
            
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            <button type="submit" id="save-btn"  class="btn btn-primary btn-sm">Update</button>
          </div>
        </form>
        </div>
      </div>
    </div> 


    <div class="order_table_widget table-responsive">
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
            <button type="button" style="background-color: <?php echo e($orderInfo->getStatus->statusName->bg_color?? ''); ?>; color:<?php echo e($orderInfo->getStatus->statusName->font_color?? ''); ?>" class="btn btn-info btn-sm" onclick="statusButton(<?php echo e($orderInfo->id); ?>)" data-toggle="modal" data-target="#staticBackdrop">
                <?php echo e($orderInfo->getStatus->statusName->office_label?? 'Empty'); ?> 
            </button>
          </td>
          <td class="text-center">
            <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Print Invoice">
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

<?php $__env->startPush('js'); ?>
<script>
  function statusButton(value){
   $('#order_id').val(value);
}  
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/order/order_list_old.blade.php ENDPATH**/ ?>