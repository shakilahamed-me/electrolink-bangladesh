
<?php $__env->startSection('title', 'System Logs'); ?>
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
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-hea  der-title float-left mb-0">System Logs</h2>
        </div>

    </div>
    <div class="content-body">
        <!-- Basic Tables start -->
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="" method="get" class="row">

                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Start Date:</strong>
                                <input type="date" class="form-control custom-input" name="start_date"
                                    placeholder="start" value="<?php echo e(request()->start_date); ?>">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>End Date:</strong>
                                <input type="date" class="form-control custom-input" name="end_date" placeholder="end"
                                    value="<?php echo e(request()->end_date); ?>">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>DB Table:</strong>
                                <select class="form-control custom-input" name="reference_table">
                                    <option value="">Select One</option>
                                    <?php $__currentLoopData = $dbTables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $table): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($table->Tables_in_toolsbangladesh_demo); ?>"
                                            <?php echo e($table->Tables_in_toolsbangladesh_demo == request()->reference_table ? 'select' : ''); ?>><?php echo e($table->Tables_in_toolsbangladesh_demo); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong></strong><br>
                                <button type="submit" class="btn-icon btn btn-primary btn-round btn-sm ">
                                    <i data-feather='search'></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">

                        <table class="table">
                            <thead>

                                <tr>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Data No</th>
                                    <th class="text-center">Reference</th>
                                    <th class="text-center">User</th>
                                    <th class="text-center">Note</th>

                                </tr>

                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $dataInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-center"><?php echo e($datas->firstItem() + $key); ?></td>
                                        <td class="text-center"><?php echo e($dataInfo->date_time); ?></td>
                                        <td class="text-center"><?php echo e($dataInfo->data_id); ?></td>
                                        <td class="text-center"><?php echo e($dataInfo->reference_table); ?></td>
                                        <td class="text-center"><?php echo e($dataInfo->adminInfo?->full_name); ?></td>
                                        <td><?php echo e($dataInfo->note); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </tbody>
                        </table>

                    </div>
                    <?php if (isset($component)) { $__componentOriginal41fa1a726c2cdc888fd1699c1c531da853ade966 = $component; } ?>
<?php $component = App\View\Components\Pagination::resolve(['datas' => $datas] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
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

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/systems/system_logs.blade.php ENDPATH**/ ?>