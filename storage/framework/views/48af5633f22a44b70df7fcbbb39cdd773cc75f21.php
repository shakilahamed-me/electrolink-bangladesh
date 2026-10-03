<?php $__env->startSection('title', 'Brand Create'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Brand Create</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.brand.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.brand.store')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" id="brand_title" name="name" required
                                    placeholder="Brand Name" />
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Subtitle</strong>
                                <input type="text" class="form-control custom-input" name="subtitle" placeholder="Subtitle" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting"
                                    placeholder="Borting" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" id="slug" name="slug" placeholder="Slug"
                                    required />
                                <?php if($errors->has('slug')): ?>
                                    <span class="error"><?php echo e($errors->first('slug')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title"
                                    placeholder="Meta Title" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Keywords</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    placeholder="Meta Keywords" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Image</strong>
                                <div class="d-flex">
                                    <input type="file" name="logo" class="form-control custom-input"
                                        placeholder="Brand Image" onchange="previewImage(event)" style="max-width: 88%">
                                    <img id="image-preview" src="#" alt="Image Preview"
                                        style="display: none; margin-left: 10px; height: 50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />

                                    <?php if($errors->has('logo')): ?>
                                        <span class="error"><?php echo e($errors->first('logo')); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <strong>Meta Description</strong>
                                <textarea name="meta_description" class="form-control custom-input" rows="3" placeholder="Meta Description"></textarea>
                            </div>

                            <div class="col-12 mt-3">
                                <h5>FAQs</h5>
                                <div id="faq-section">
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
                                </div>
                                <button type="button" class="btn btn-sm btn-info mt-1" id="add-faq">Add FAQ</button>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse mt-3">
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
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
    <script>
    function previewImage(event) {
        const input = event.target;
        const reader = new FileReader();

        reader.onload = function() {
            const preview = document.getElementById('image-preview');
            preview.src = reader.result;
            preview.style.display = 'block';

        }
        if( input.files && input.files[0]){
            reader.readAsDataURL(input.files[0]);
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


<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/brand/create.blade.php ENDPATH**/ ?>