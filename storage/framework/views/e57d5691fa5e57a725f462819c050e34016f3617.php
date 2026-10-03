<?php $__env->startSection('title', 'Order List'); ?>
<?php $__env->startPush('css'); ?>
    <style>
        .table th,
        .table td {
            padding: 0.2rem 0.2rem;
            !important;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Order List</h2>
                </div>

            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form action="" method="get" class="row">
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Order ID:</strong>
                                <input type="text" class="form-control custom-input" name="order_id" placeholder="name"
                                    value="<?php echo e(request()->order_id); ?>">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Status:</strong>
                                <select name="status_id" class="form-control custom-input">
                                    <option value="">All</option>
                                    <?php $__currentLoopData = $orderStatusList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($status->id); ?>"
                                            <?php echo e(request('status_id') == $status->id ? 'selected' : ''); ?>>
                                            <?php echo e($status->office_label); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Start Date:</strong>
                                <input type="date" class="form-control custom-input" name="start_date"
                                    placeholder="start" value="<?php echo e(request()->order_id); ?>">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>End Date:</strong>
                                <input type="date" class="form-control custom-input" name="end_date" placeholder="end"
                                    value="<?php echo e(request()->order_id); ?>">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong></strong><br>
                                 <button type="submit"
                                    class="btn btn-primary btn-round btn-sm d-flex align-items-center justify-content-center"
                                    style="min-width: 100px; min-height:38px; gap: 8px;">
                                    <i data-feather="search" style="width: 14px; height: 14px;"></i>
                                    <span>Search</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">

                        <table class="table">
                            <thead>

                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">Order No</th>
                                    <th class="text-center">Order Date</th>
                                    <th class="text-center">Customer</th>
                                    <th class="text-center">Delivery Address</th>
                                    <th class="text-center">Order Amount</th>
                                    <th class="text-center">Payment Info</th>
                                    <th class="text-center"> Status</th>
                                    <th class="text-center">Action</th>
                                </tr>

                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $orderList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $orderInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-center"><?php echo e($orderList->firstItem() + $key); ?></td>
                                        <td><?php echo e($orderInfo->order_no); ?></td>
                                        <td><?php echo e($orderInfo->order_date); ?></td>
                                        <td><?php echo e($orderInfo->customerInfo?->name ?? ''); ?></td>
                                        <td>
                                            <?php echo e($orderInfo->deliveryAddress?->name ?? ''); ?><br>
                                            <?php echo e($orderInfo->deliveryAddress?->phone ?? ''); ?><br>
                                            <?php echo e($orderInfo->deliveryAddress?->address ?? ''); ?>

                                        </td>
                                        <td class="text-right"><?php echo e($orderInfo->total_amount ?? ''); ?></td>
                                        <td class="text-right"><?php echo e($orderInfo->paymentInfo ?? ''); ?></td>
                                        <td class="text-center">
                                            <span class="badge round-pill"
                                                style="padding: 0.35rem; background-color: <?php echo e($orderInfo->lastStatus?->bg_color ?? ''); ?>; color:<?php echo e($orderInfo->lastStatus->font_color ?? ''); ?>">
                                                <?php echo e($orderInfo->lastStatus->office_label ?? ''); ?>

                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?php echo e(route('admin.order.statusLogs', ['order_id' => $orderInfo->id])); ?>"
                                                class="btn btn-sm btn-warning btn_modal" title="status log">
                                                <i data-feather='list'></i>
                                            </a>
                                            <a href="<?php echo e(route('admin.order.invoice.print', ['order_no' => $orderInfo->order_no])); ?>"
                                                target="_blank" class="btn btn-sm btn-primary" title="Print Invoice">
                                                <i data-feather='printer'></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </tbody>
                        </table>

                    </div>
                    <?php if (isset($component)) { $__componentOriginal41fa1a726c2cdc888fd1699c1c531da853ade966 = $component; } ?>
<?php $component = App\View\Components\Pagination::resolve(['datas' => $orderList] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\Pagination::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal41fa1a726c2cdc888fd1699c1c531da853ade966)): ?>
<?php $component = $__componentOriginal41fa1a726c2cdc888fd1699c1c531da853ade966; ?>
<?php unset($__componentOriginal41fa1a726c2cdc888fd1699c1c531da853ade966); ?>
<?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Basic Tables end -->

        

    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
    <script>
        function statusButton(value) {
            $('#order_id').val(value);
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/order/index.blade.php ENDPATH**/ ?>