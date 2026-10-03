<?php $__env->startSection('title', 'Home About Content Management'); ?>
<?php $__env->startSection('content'); ?>
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Home About Content</h2>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <!-- Content Form -->
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.homeAbout.store')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id ?? ''); ?>" name="id" />

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Subtitle</strong>
                                <input type="text" class="form-control custom-input" name="sub_title"
                                    value="<?php echo e($dataInfo->sub_title ?? ''); ?>" placeholder="e.g. CLIENT ASSISTANCE & SOLUTIONS" />
                            </div>

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title"
                                    value="<?php echo e($dataInfo->title ?? ''); ?>" required placeholder="e.g. Our Precision Will Bring Your Satisfaction" />
                                <small class="text-muted">Use **word** to highlight text (e.g. Our Precision **Will Bring Your Satisfaction**)</small>
                            </div>

                            <div class="col-md-12 col-sm-12 form-group">
                                <strong>Description</strong>
                                <textarea class="form-control custom-input" name="description" rows="5"
                                    placeholder="Type Description"><?php echo e($dataInfo->description ?? ''); ?></textarea>
                            </div>

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Button Text</strong>
                                <input type="text" class="form-control custom-input" name="button_text"
                                    value="<?php echo e($dataInfo->button_text ?? ''); ?>" placeholder="e.g. Read More" />
                            </div>

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Button Link</strong>
                                <input type="text" class="form-control custom-input" name="button_link"
                                    value="<?php echo e($dataInfo->button_link ?? ''); ?>" placeholder="e.g. /about-us" />
                            </div>

                            <hr class="w-100">
                            <h4 class="col-12 mb-2">Features</h4>

                            <?php $__currentLoopData = [1, 2, 3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-4 col-sm-12">
                                <div class="card border p-1">
                                    <h5>Feature <?php echo e($i); ?></h5>
                                    <div class="form-group">
                                        <strong>Title</strong>
                                        <input type="text" class="form-control custom-input" name="feature_<?php echo e($i); ?>_title"
                                            value="<?php echo e($dataInfo->{'feature_'.$i.'_title'} ?? ''); ?>" placeholder="Feature Title" />
                                    </div>
                                    <div class="form-group">
                                        <strong>Icon Upload</strong>
                                        <input type="file" class="form-control custom-input icon-input" name="feature_<?php echo e($i); ?>_icon" data-preview="icon-preview-<?php echo e($i); ?>" />
                                        <div class="mt-1">
                                            <?php if(isset($dataInfo->{'feature_'.$i.'_icon'}) && $dataInfo->{'feature_'.$i.'_icon'} && !str_contains($dataInfo->{'feature_'.$i.'_icon'}, 'flaticon')): ?>
                                                <img src="<?php echo e(asset($dataInfo->{'feature_'.$i.'_icon'})); ?>" id="icon-preview-<?php echo e($i); ?>" class="img-fluid rounded border" style="height: 50px; width: 50px; object-fit: contain;">
                                            <?php else: ?>
                                                <img src="<?php echo e(asset('frontend/images/no-image.jpg')); ?>" id="icon-preview-<?php echo e($i); ?>" class="img-fluid rounded border" style="height: 50px; width: 50px; object-fit: contain;">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <hr class="w-100">
                            <h4 class="col-12 mb-2">Carousel Images</h4>
                            
                            <div class="col-md-12 col-sm-12 form-group">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong>Upload New Images</strong>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-image-btn">
                                        <i data-feather="plus"></i> Add Images
                                    </button>
                                </div>
                                <input type="file" class="form-control d-none" id="carousel-images" name="images[]" multiple />
                                <div id="new-images-preview" class="row"></div>
                            </div>

                            <?php if(isset($dataInfo->images) && $dataInfo->images->count() > 0): ?>
                            <div class="col-12">
                                <h6 class="mb-1">Current Gallery Images</h6>
                                <div class="row">
                                    <?php $__currentLoopData = $dataInfo->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-2 col-sm-4 mb-2 text-center" id="image-row-<?php echo e($image->id); ?>">
                                        <div class="position-relative">
                                            <img src="<?php echo e(asset($image->image)); ?>" class="img-fluid rounded shadow-sm mb-1" style="height: 100px; width: 100%; object-fit: cover;">
                                            <button type="button" class="btn btn-danger btn-sm p-0 position-absolute delete-image" data-id="<?php echo e($image->id); ?>" style="top: 5px; right: 5px; width: 25px; height: 25px; border-radius: 50%;">
                                                <i data-feather="x" style="width: 14px; height: 14px;"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="col-12 d-flex flex-row-reverse mt-3">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Save Changes
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script>
        // Trigger file input
        $('#add-image-btn').on('click', function() {
            $('#carousel-images').click();
        });

        // Carousel images preview
        $('#carousel-images').on('change', function() {
            const previewContainer = $('#new-images-preview');
            previewContainer.empty();
            
            if (this.files) {
                Array.from(this.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const html = `
                            <div class="col-md-2 col-sm-4 mb-2">
                                <img src="${e.target.result}" class="img-fluid rounded border shadow-sm" style="height: 100px; width: 100%; object-fit: cover;">
                            </div>
                        `;
                        previewContainer.append(html);
                    }
                    reader.readAsDataURL(file);
                });
            }
        });

        // Icon preview
        $('.icon-input').on('change', function() {
            const previewId = $(this).data('preview');
            const previewImg = $('#' + previewId);
            
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.attr('src', e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        $(document).on('click', '.delete-image', function() {
            if (confirm('Are you sure you want to delete this image?')) {
                const id = $(this).data('id');
                let deleteUrl = "<?php echo e(route('admin.homeAbout.deleteImage', ':id')); ?>";
                deleteUrl = deleteUrl.replace(':id', id);
                $.ajax({
                    url: deleteUrl,
                    type: 'DELETE',
                    data: {
                        _token: "<?php echo e(csrf_token()); ?>"
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#image-row-' + id).remove();
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    }
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/homeAbout/index.blade.php ENDPATH**/ ?>