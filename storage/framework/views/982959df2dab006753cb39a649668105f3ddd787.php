<?php $__env->startSection('description', 'Tools E-commerce'); ?>
<?php $__env->startSection('title', 'Tools'); ?>
<?php $__env->startSection('customer_content'); ?>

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
                            <form action="" method="get">
                                <?php echo csrf_field(); ?>
                                <div class="input_groups position-relative">
                                    <input type="text" placeholder="Search" name="order_no">
                                    <button type="submit" class="position-absolute">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4">

            <div class="order_table_widget table-responsive mt-4" style="padding: 5px">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">#</th>
                            <th>Order No</th>
                            <th>Order Date</th>
                            <th>Delivery Address</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <!-- table collapse one -->
                    <?php $__currentLoopData = $orderList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $orderInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="text-center"><?php echo e($orderList->firstItem() + $key); ?></td>
                            <td><?php echo e($orderInfo->order_no); ?></td>
                            <td><?php echo e($orderInfo->order_date); ?></td>
                            <td>
                                <?php echo e($orderInfo->deliveryAddress?->name); ?><br>
                                <?php echo e($orderInfo->deliveryAddress?->phone); ?><br>
                                <?php echo e($orderInfo->deliveryAddress?->address); ?><br>
                            </td>
                            <td class="text-end"><?php echo e($orderInfo->total_amount ?? 0.00); ?></td>
                            <td class="text-center">
                                <?php if(!is_null($orderInfo->lastStatus)): ?>
                                    <span class="badge p-1"
                                        style="background-color:<?php echo e($orderInfo->lastStatus?->bg_color ?? 'blue'); ?>;color:<?php echo e($orderInfo->lastStatus?->font_color ?? 'white'); ?>;">
                                        <?php echo e($orderInfo->lastStatus?->customer_label ?? ''); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?php echo e(route('customer.invoicePrint',['order_no'=>$orderInfo->order_no])); ?>" class="btn btn-sm btn-primary" title="Print Invoice">
                                    <i class="fa fa-print"></i>
                                </a>
                                <a href="<?php echo e(route('customer.challanPrint',['order_no'=>$orderInfo->order_no])); ?>" class="btn btn-sm btn-primary" title="Print Challan">
                                    <i class="fa fa-file"></i>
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

<?php echo $__env->make('customers.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/customers/orders.blade.php ENDPATH**/ ?>