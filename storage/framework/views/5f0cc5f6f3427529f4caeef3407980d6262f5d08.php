<?php $__env->startSection('title', 'Brand Edit'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Brand Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="<?php echo e(route('admin.brand.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.brand.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id">

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name"
                                    value="<?php echo e($dataInfo->name); ?>" required placeholder="Brand Name" id="brand_title" />
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Subtitle</strong>
                                <input type="text" class="form-control custom-input" name="subtitle" value="<?php echo e($dataInfo->subtitle); ?>" placeholder="Subtitle" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting"
                                    value="<?php echo e($dataInfo->sorting); ?>" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    value="<?php echo e($dataInfo->slug); ?>" placeholder="Slug" required />
                                <?php if($errors->has('slug')): ?>
                                    <span class="error"><?php echo e($errors->first('slug')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title"
                                    value="<?php echo e($dataInfo->meta_title); ?>" placeholder="Meta Title" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Keywords</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    value="<?php echo e($dataInfo->meta_keywords); ?>" placeholder="Meta Keywords" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">


                                <div class="d-flex">
                                    <strong>Image</strong>
                                    <input type="file" name="logo" class="form-control custom-input"
                                        onchange="previewImage(event)" placeholder="Brand Logo" style="width:88%">
                                    <?php if($errors->has('logo')): ?>
                                        <span class="error"><?php echo e($errors->first('logo')); ?></span>
                                    <?php endif; ?>

                                    <img id="image-preview"
                                        src="<?php echo e($dataInfo->logo ? asset($dataInfo->logo) : asset('no-image.png')); ?>"
                                        alt="Image Preview"
                                        style="display:block; margin-left:10px; height:50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                                </div>


                            </div>
                            <div class="col-md-12 form-group">
                                <strong>Meta Description</strong>
                                <textarea name="meta_description" class="form-control custom-input" rows="3" placeholder="Meta Description"><?php echo e($dataInfo->meta_description); ?></textarea>
                            </div>

                            <div class="col-12 mt-3">
                                <h5>FAQs</h5>
                                <div id="faq-section">
                                    <?php if($faqs->count() > 0): ?>
                                        <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="row faq-item mb-2">
                                            <div class="col-md-5">
                                                <input type="text" name="question[]" class="form-control" value="<?php echo e($faq->question); ?>" placeholder="Question">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="answer[]" class="form-control" value="<?php echo e($faq->answer); ?>" placeholder="Answer">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-sm btn-danger remove-faq" style="margin-top:2px;">X</button>
                                            </div>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <div class="row faq-item mb-2">
                                            <div class="col-md-5">
                                                <input type="text" name="question[]" class="form-control" placeholder="Question">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="answer[]" class="form-control" placeholder="Answer">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-sm btn-danger remove-faq" style="margin-top:2px;">X</button>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-sm btn-info mt-1" id="add-faq">Add FAQ</button>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse mt-3">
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
            output.style.display('block');

        }
        if (event.target.files[0]) {
         reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
<script type="text/javascript">
       $('#brand_title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });
         function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }

        $(document).ready(function() {
            $('#add-faq').click(function() {
                var html = `
                    <div class="row faq-item mb-2">
                        <div class="col-md-5">
                            <input type="text" name="question[]" class="form-control" placeholder="Question">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="answer[]" class="form-control" placeholder="Answer">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-danger remove-faq" style="margin-top:2px;">X</button>
                        </div>
                    </div>
                `;
                $('#faq-section').append(html);
            });

            $(document).on('click', '.remove-faq', function() {
                $(this).closest('.faq-item').remove();
            });
        });

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/brand/edit.blade.php ENDPATH**/ ?>