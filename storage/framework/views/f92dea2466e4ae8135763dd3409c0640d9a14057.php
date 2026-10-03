<?php $__env->startSection('title', 'Slider Edit'); ?>
<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Slider Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.slider.index')); ?>"> <i
                            data-feather="list"></i>List View</a>
                </div>
            </div>
            <div class="row">
                <div class="col-12" id="basic-table">
                    <div class="card-body">
                        <form class="row" id="ajax_form"
                            action="<?php echo e(route('admin.slider.update', ['id' => $dataInfo->id ?? ''])); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id ?? ''); ?>" name="id" />
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title"
                                    value="<?php echo e($dataInfo->title); ?>" required placeholder="Type Slider Name" />
                                <?php if($errors->has('title')): ?>
                                    <span class="error"><?php echo e($errors->first('title')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Tagline</strong>
                                <input type="text" class="form-control custom-input" name="tagline"
                                    value="<?php echo e($dataInfo->tagline); ?>" placeholder="Type Slider Tagline" />
                                <?php if($errors->has('tagline')): ?>
                                    <span class="error"><?php echo e($errors->first('tagline')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Caption</strong>
                                <input type="text" class="form-control custom-input" name="caption"
                                    value="<?php echo e($dataInfo->caption); ?>" placeholder="Type Slider Caption" />
                                <?php if($errors->has('caption')): ?>
                                    <span class="error"><?php echo e($errors->first('caption')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Url</strong>
                                <input type="url" class="form-control custom-input" name="button_url"
                                    value="<?php echo e($dataInfo->button_url); ?>" placeholder="Button Url Here" />
                                <?php if($errors->has('button_url')): ?>
                                    <span class="error"><?php echo e($errors->first('button_url')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Text</strong>
                                <input type="text" class="form-control custom-input" name="button_text"
                                    value="<?php echo e($dataInfo->button_text); ?>" placeholder="Button Text Here" />
                                <?php if($errors->has('button_text')): ?>
                                    <span class="error"><?php echo e($errors->first('button_text')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Url2</strong>
                                <input type="url" class="form-control custom-input" name="button_url2"
                                    value="<?php echo e($dataInfo->button_url2); ?>" placeholder="Button Url Here" />
                                <?php if($errors->has('button_url2')): ?>
                                    <span class="error"><?php echo e($errors->first('button_url2')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Text2</strong>
                                <input type="text" class="form-control custom-input" name="button_text2"
                                    value="<?php echo e($dataInfo->button_text2); ?>" placeholder="Button Text Here" />
                                <?php if($errors->has('button_text2')): ?>
                                    <span class="error"><?php echo e($errors->first('button_text2')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Url Type</strong>
                                <select class="form-control custom-input" name="url_type" id="">
                                    <option value="">--Select A Url Type--</option>
                                    <option value="_self" <?php echo e($dataInfo->url_type == '_self' ? 'selected' : ''); ?>>Self
                                        Window</option>
                                    <option value="_blank" <?php echo e($dataInfo->url_type == '_blank' ? 'selected' : ''); ?>>Blank
                                        Window</option>
                                    <option value="_top" <?php echo e($dataInfo->url_type == '_top' ? 'selected' : ''); ?>>Top Window
                                    </option>
                                    <option value="_parent" <?php echo e($dataInfo->url_type == '_parent' ? 'selected' : ''); ?>>Parent
                                        Window</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" required class="form-control custom-input" name="sorting"
                                    value="<?php echo e($dataInfo->sorting); ?>" placeholder="Type Sorting">
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slider</strong>
                                <input type="file" name="slider" class="form-control custom-input"
                                    placeholder="Slider Image" onchange="previewImage(event)">
                                <small class="text-muted">Required size: 1920x930 px</small>
                                <?php if($errors->has('slider')): ?>
                                    <span class="error"><?php echo e($errors->first('slider')); ?></span>
                                <?php endif; ?>

                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong></strong>
                                    <img id="image-preview"
                                    src="<?php echo e($dataInfo->slider ? asset($dataInfo->slider) : asset('no-image.png')); ?>"
                                    alt="Image Preview"
                                    style="display:block; margin-left:10px; margin-top:10px; height:100px; width:100px; border:1px solid #ccc; padding:3px; border-radius:5px;" />

                            </div>

                            <div class="col-md-12 col-sm-12 form-group d-none">
                                <strong>Description</strong>
                                <textarea class="form-control custom-input" name="description" rows="3" placeholder="Description"><?php echo e($dataInfo->description); ?></textarea>
                            </div>
                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Save
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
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

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/slider/edit.blade.php ENDPATH**/ ?>