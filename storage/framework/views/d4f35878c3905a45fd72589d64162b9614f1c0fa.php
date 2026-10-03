
<?php $__env->startSection('title', 'System Error Logs'); ?>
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
            <h2 class="content-hea  der-title float-left mb-0">System Error Logs</h2>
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
                                <strong></strong><br>
                                <button type="submit" class="btn-icon btn btn-primary btn-round btn-sm ">
                                    <i data-feather='search'></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <?php if (isset($component)) { $__componentOriginal4ab1d336656b8b331f7d4493645faf81a229e972 = $component; } ?>
<?php $component = App\View\Components\BaseTable::resolve(['tableHeaders' => $tableHeaders,'dataFields' => $dataFields,'datas' => $datas] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('base-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\BaseTable::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4ab1d336656b8b331f7d4493645faf81a229e972)): ?>
<?php $component = $__componentOriginal4ab1d336656b8b331f7d4493645faf81a229e972; ?>
<?php unset($__componentOriginal4ab1d336656b8b331f7d4493645faf81a229e972); ?>
<?php endif; ?>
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

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/systems/system_errors.blade.php ENDPATH**/ ?>