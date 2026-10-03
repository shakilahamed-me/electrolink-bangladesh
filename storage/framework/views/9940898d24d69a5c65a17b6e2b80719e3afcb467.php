<?php $__env->startSection('title', 'Product Reviews'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="page-header">
            <div class="col-8">
                <h2 class="content-header-title float-left mb-0">Product Reviews</h2>
            </div>
        </div>
        <div class="content-body">
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form action="" method="get" class="row">
                            <div class="col-md-3 col-sm-6 form-group">
                                <strong>Review Text:</strong>
                                <input class="form-control custom-input" name="review" placeholder="Search review..."
                                    value="<?php echo e(request()->review); ?>">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Status:</strong>
                                <select class="form-control custom-input" name="status">
                                    <option value="">All</option>
                                    <option value="Inactive" <?php echo e(request()->status == 'Inactive' ? 'selected' : ''); ?>>Pending</option>
                                    <option value="Active" <?php echo e(request()->status == 'Active' ? 'selected' : ''); ?>>Approved</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>&nbsp;</strong><br>
                                <button type="submit"
                                    class="btn btn-primary btn-round btn-sm d-flex align-items-center justify-content-center"
                                    style="min-width: 100px; min-height:38px; gap: 8px;">
                                    <i data-feather="search" style="width: 14px; height: 14px;"></i>
                                    <span>Search</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive px-1">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Reviewer</th>
                                    <th>Product</th>
                                    <th>Rating</th>
                                    <th>Review</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $datas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($datas->firstItem() + $index); ?></td>
                                    <td><?php echo e($review->reviewer_name ?? $review->customer_name ?? 'Anonymous'); ?></td>
                                    <td><?php echo e($review->product_name); ?></td>
                                    <td>
                                        <span class="text-warning">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <?php if($i <= $review->rating): ?>
                                                    &#9733;
                                                <?php else: ?>
                                                    &#9734;
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </span>
                                        (<?php echo e($review->rating); ?>/5)
                                    </td>
                                    <td style="max-width: 250px;"><?php echo e(Str::limit($review->review, 100)); ?></td>
                                    <td>
                                        <?php if($review->status == 'Active'): ?>
                                            <span class="badge badge-success">Approved</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($review->created_at ? $review->created_at->format('d M Y') : ''); ?></td>
                                    <td>
                                        <div class="d-flex gap-1" style="gap: 4px;">
                                            <?php if($review->status == 'Inactive'): ?>
                                                <a href="<?php echo e(route('admin.product.status.change.review', ['id' => $review->id, 'status' => 'Active'])); ?>"
                                                   class="btn btn-success btn-sm status_change"
                                                   title="Approve Review">
                                                    <i data-feather="check" style="width:14px;height:14px;"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo e(route('admin.product.status.change.review', ['id' => $review->id, 'status' => 'Inactive'])); ?>"
                                                   class="btn btn-secondary btn-sm status_change"
                                                   title="Revoke Approval">
                                                    <i data-feather="x" style="width:14px;height:14px;"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?php echo e(route('admin.product.destroyReview', ['id' => $review->id])); ?>"
                                               class="btn btn-danger btn-sm delete"
                                               title="Delete">
                                                <i data-feather="trash-2" style="width:14px;height:14px;"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="text-center">No reviews found.</td>
                                </tr>
                                <?php endif; ?>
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
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/review/index.blade.php ENDPATH**/ ?>