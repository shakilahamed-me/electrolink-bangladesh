
<?php $__env->startSection('title','Unit Edit'); ?>
<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="row mb-2 mt-1">
                        <div class="col-8">
                            <h2 class="content-header-title float-left mb-0">Unit Edit</h2>
                        </div>
                        <div class="col-4 d-flex flex-row-reverse">
                            <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.unit.index')); ?>">List View</a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.unit.update', ['id' => $dataInfo->id])); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id"/>


                            <div class="col-md-12 col-sm-12 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name" value="<?php echo e($dataInfo->name); ?>" id="category_title" required placeholder="Type Category Name"/>
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
<script type="text/javascript">

        if ( $('#parent_input_show').val() == 'Sub') {
            $('#parent_input').show();
        } else {
            $('#parent_input').hide();
        }

        $('#parent_input_show').on('change', function() {
            if (this.value == 'Sub') {
                $('#parent_input').show();
            } else {
                $('#parent_input').hide();
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/unit/edit.blade.php ENDPATH**/ ?>