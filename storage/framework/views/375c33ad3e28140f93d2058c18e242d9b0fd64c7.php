<?php $__env->startSection('title', 'Banner Edit'); ?>
<?php $__env->startSection('content'); ?>


    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Banner Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.banner.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-xl-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form"
                            action="<?php echo e(route('admin.banner.update', ['id' => $dataInfo->id])); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Banner Title</strong>
                                <input type="text" class="form-control custom-input" name="title"
                                    value="<?php echo e($dataInfo->title); ?>" required placeholder="Type Banner Name" />
                                <?php if($errors->has('title')): ?>
                                    <span class="error"><?php echo e($errors->first('title')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>URL</strong>
                                <input type="text" required class="form-control custom-input" name="target_url"
                                    value="<?php echo e($dataInfo->target_url); ?>" placeholder="Target URL" />
                                <?php if($errors->has('target_url')): ?>
                                    <span class="error"><?php echo e($errors->first('target_url')); ?></span>
                                <?php endif; ?>
                            </div>
                            

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Banner</strong>
                                <input type="file" name="banner" class="form-control custom-input"
                                    placeholder="Banner Image" onchange="previewImage(event)">
                                <?php if($errors->has('banner')): ?>
                                    <span class="error"><?php echo e($errors->first('banner')); ?></span>
                                <?php endif; ?>
                                <small>Image Recommended Size: 1920px x 445px</small>

                            </div>
                            <div class="col-md-4">
                                 <img id="image-preview"
                                    src="<?php echo e($dataInfo->banner ? asset($dataInfo->banner) : asset('no-image.png')); ?>"
                                    alt="Image Preview"
                                    style="display:block; margin-left:10px; margin-top:10px; height:100px; width:100px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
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
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('image-preview');
                output.src = reader.result;
                output.style.display = 'block';
            };
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/banner/edit.blade.php ENDPATH**/ ?>