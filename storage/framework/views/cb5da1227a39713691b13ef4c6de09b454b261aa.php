<?php $__env->startSection('title', 'Child Category List'); ?>

<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Child Category List</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route(($routePrefix ?? 'admin') . '.category.child.create')); ?>"><i data-feather="plus"></i> Add New</a>
                </div>
            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">

                    <div class="card-body">
                        <form action="" method="get" class="row">

                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Name:</strong>
                                <input class="form-control custom-input" name="name" placeholder="Name"
                                    value="<?php echo e(request()->name); ?>">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Parent Category:</strong>
                                <select class="form-control custom-input" name="parent_id">
                                    <option value="">Choose A Category</option>
                                    <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>"
                                            <?php echo e(request()->parent_id == $category->id ? 'selected' : ''); ?>>
                                            <?php echo e($category->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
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


<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/category/child/index.blade.php ENDPATH**/ ?>