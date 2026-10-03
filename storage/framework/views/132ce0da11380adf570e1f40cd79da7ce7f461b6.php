<?php $__env->startSection('title', 'Footer Menu Edit'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Footer Menu Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.footerMenu.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form"
                            action="<?php echo e(route('admin.footerMenu.update', ['id' => $dataInfo->id])); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id" />

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Menu Type</strong>
                                <select class="form-control custom-input" name="type" id="parent_input_show">
                                    <option value="">--Select A Menu Type--</option>
                                    <option value="Main" <?php echo e($dataInfo->type == 'Main' ? 'selected' : ''); ?>>Main Category
                                    </option>
                                    <option value="Sub" <?php echo e($dataInfo->type == 'Sub' ? 'selected' : ''); ?>>Sub Category
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group" id="parent_input">
                                <strong>Parent Menu</strong>
                                <select class="form-control custom-input" name="parent_id" id="">
                                    <option value="">--Select A Menu Type--</option>
                                    <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($menu->id); ?>"
                                            <?php echo e($dataInfo->parent_id == $menu->id ? 'selected' : ''); ?>><?php echo e($menu->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name"
                                    value="<?php echo e($dataInfo->name); ?>" id="name" required
                                    placeholder="Type Category Name" />
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Target Url</strong>
                                <input type="text" class="form-control custom-input" name="target_url"
                                    value="<?php echo e($dataInfo->target_url); ?>" id="target_url"
                                    placeholder="Type target url Here" />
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
        if ($('#parent_input_show').val() == 'Sub') {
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

    <script type="text/javascript">
        $('#name').keyup(function(e) {
            $('#target_url').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/footerMenu/edit.blade.php ENDPATH**/ ?>