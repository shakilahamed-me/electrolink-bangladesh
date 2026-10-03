<?php $__env->startSection('title', 'Child Category Create'); ?>
<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0"> Child Category Create</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route(($routePrefix ?? 'admin') . '.category.child.index')); ?>"><i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.category.store')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="type" value="Child">
                            <input type="hidden" name="module" value="<?php echo e($module ?? 'Product'); ?>">
                            <div class="col-md-4 col-sm-6 form-group">
                                <label>Main Category</label>
                                <select name="main_category" id="main_category" class="form-control">
                                    <option value="">--Select Main Category--</option>
                                    <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>Sub Category</label>
                                <select name="parent_id" id="sub_category" class="form-control">
                                    <option value="">--Select Sub Category--</option>
                                </select>
                            </div>


                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control custom-input" name="name" id="category_title"
                                    required placeholder="Enter Category Name" />
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>


                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="form-label">Slug</label>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    placeholder="Enter Slug Here" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="form-label">Meta Title</label>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Enter Meta Title" />
                                <?php if($errors->has('meta_title')): ?>
                                    <span class="error"><?php echo e($errors->first('meta_title')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="form-label">Meta Keyword</label>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    id="meta_keywords" placeholder="Type Meta Keyword" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group d-none">
                                <label class="form-label">Tagline</label>
                                <input type="text" class="form-control custom-input" name="tagline" id="tagline"
                                    placeholder="Category Tag line " />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group d-none" id="image_field">
                                <label class="form-label">Image</label>
                                <div class="d-flex align-items-center">
                                    <input type="file" name="image" class="form-control custom-input"
                                        placeholder="Category Image" onchange="previewImage(event)" style="max-width: 88%;">
                                    <img id="image-preview" src="#" alt="Image Preview"
                                        style="display: none; margin-left: 10px; height: 50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                                </div>
                                <small class="text-muted">Required size: 1040x694 px</small>
                                <?php if($errors->has('image')): ?>
                                    <span class="error"><?php echo e($errors->first('image')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <label class="form-label">Meta Description</label>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Enter Target Description"></textarea>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <label class="form-label">Description</label>
                                <textarea class="form-control custom-input" name="description" id="description" rows="5"
                                    placeholder="Description"></textarea>
                            </div>

                            <div class="col-md-12 mt-2">
                                <div class="card border">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h4 class="mb-0">Frequently Asked Questions (FAQs)</h4>
                                        <button type="button" class="btn btn-sm btn-success add-faq">
                                            <i data-feather="plus"></i> Add FAQ
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div id="faq-container">
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse mt-2">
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
    <script type="text/javascript">
        $('#category_title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>

    <script>
        $('#main_category').change(function() {
            let mainCatId = $(this).val();

            if (mainCatId) {
                $.ajax({
                    url: "<?php echo e(route('admin.category.getSubCategories')); ?>",
                    type: "GET",
                    data: {
                        parent_id: mainCatId
                    },
                    success: function(response) {
                        $('#sub_category').empty();
                        $('#sub_category').append('<option value="">--Select Sub Category--</option>');
                        $.each(response, function(key, value) {
                            $('#sub_category').append('<option value="' + value.id + '">' +
                                value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#sub_category').empty();
                $('#sub_category').append('<option value="">--Select Sub Category--</option>');
            }
        });
    </script>

    <script>
        function previewImage(event) {
            const input = event.target;
            const reader = new FileReader();

            reader.onload = function() {
                const preview = document.getElementById('image-preview');
                preview.src = reader.result;
                preview.style.display = 'block';
            }

            if (input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }

        $(document).on('click', '.add-faq', function() {
            let html = `
                <div class="faq-item border p-2 mb-2">
                    <div class="row">
                        <div class="col-md-11">
                            <div class="form-group">
                                <label>Question</label>
                                <input type="text" name="faq_question[]" class="form-control" placeholder="Enter Question">
                            </div>
                            <div class="form-group mb-0">
                                <label>Answer</label>
                                <textarea name="faq_answer[]" class="form-control" rows="3" placeholder="Enter Answer"></textarea>
                            </div>
                        </div>
                        <div class="col-md-1 d-flex align-items-center justify-content-center">
                            <button type="button" class="btn btn-sm btn-danger remove-faq">
                                <i data-feather="trash"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
            $('#faq-container').append(html);
            feather.replace();
        });

        $(document).on('click', '.remove-faq', function() {
            $(this).closest('.faq-item').remove();
        });
    </script>

    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "300px",
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/category/child/create.blade.php ENDPATH**/ ?>