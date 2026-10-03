<?php $__env->startSection('title', 'Sub Category Edit'); ?>
<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Sub Category Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="<?php echo e(route(($routePrefix ?? 'admin') . '.category.sub.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.category.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id">
                            <input type="hidden" value="<?php echo e($dataInfo->type); ?>" name="type">

                            <div class="col-md-4 col-sm-6 form-group" id="parent_input">
                                <strong>Parent Category</strong>
                                <select class="form-control custom-input" name="parent_id" id="parent_id">
                                    <option value="">--Select A Parent Category--</option>
                                        <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($category->id); ?>"
                                                <?php if($dataInfo->parent_id == $category->id): ?> selected <?php endif; ?>>
                                                <?php echo e($category->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>

                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="name" id="category_title"
                                    required placeholder="Enter Category Name" value="<?php echo e($dataInfo->name); ?>" />
                                <?php if($errors->has('name')): ?>
                                    <span class="error"><?php echo e($errors->first('name')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    placeholder="Enter Slug Here" value="<?php echo e($dataInfo->slug); ?>" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Enter Meta Title" value="<?php echo e($dataInfo->meta_title); ?>" />
                                <?php if($errors->has('meta_title')): ?>
                                    <span class="error"><?php echo e($errors->first('meta_title')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Keyword</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    id="meta_keywords" placeholder="Enter Meta Keyword"
                                    value="<?php echo e($dataInfo->meta_keywords); ?>" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Tagline</strong>
                                <input type="text" class="form-control custom-input" name="tagline" id="tagline"
                                    placeholder="Category Tag line " value="<?php echo e($dataInfo->tagline); ?>" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group" id="sorting_field">
                                <label class="form-label">Sorting</label>
                                <input type="number" class="form-control custom-input" name="sorting" id="sorting"
                                    placeholder="Category Sorting " value="<?php echo e($dataInfo->sorting); ?>" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group" id="image_field">
                                <strong>Image</strong>
                                <div class="d-flex align-items-center">
                                    <div style="width: 88%;">
                                        <input type="file" name="image" class="form-control custom-input"
                                            placeholder="Category Image" onchange="previewImage(event)">
                                            <?php if($errors->has('image')): ?>
                                            <span class="error"><?php echo e($errors->first('image')); ?></span>
                                            <?php endif; ?>
                                              <small class="text-muted">Required size: 370x180 px</small>
                                        </div>
                                        <div style="width: 12%; text-align: center;">
                                            <img id="image-preview"
                                            src="<?php echo e($dataInfo->image ? asset($dataInfo->image) : asset('no-image.png')); ?>"
                                            alt="Image Preview"
                                            style="display:block; margin-left:10px; height:50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                                        </div>

                                </div>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <label class="form-label">Meta Description</label>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Target Description"><?php echo e($dataInfo->meta_description); ?></textarea>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <label class="form-label">Description</label>
                                <textarea class="form-control custom-input" name="description" id="description" rows="5"
                                    placeholder="Description"><?php echo $dataInfo->description; ?></textarea>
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
                                            <?php $__currentLoopData = $dataInfo->faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="faq-item border p-2 mb-2">
                                                    <div class="row">
                                                        <div class="col-md-11">
                                                            <div class="form-group">
                                                                <label>Question</label>
                                                                <input type="text" name="faq_question[]" class="form-control" value="<?php echo e($faq->question); ?>" placeholder="Enter Question">
                                                            </div>
                                                            <div class="form-group mb-0">
                                                                <label>Answer</label>
                                                                <textarea name="faq_answer[]" class="form-control" rows="3" placeholder="Enter Answer"><?php echo e($faq->answer); ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                            <button type="button" class="btn btn-sm btn-danger remove-faq">
                                                                <i data-feather="trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse mt-2">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <a href="<?php echo e(route(($routePrefix ?? 'admin') . '.category.sub.index')); ?>" class="btn btn-warning btn-icon mr-1">
                                    <i data-feather='refresh-ccw'></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div>
    </div>
<?php $__env->stopSection(); ?>

<!-- Add this part at the end of your existing JavaScript code -->
<?php $__env->startPush('js'); ?>
    <script type="text/javascript">
        $('#category_title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
            // $('#meta_title').val(convertToSlug($(this).val()));
            // $('#meta_description').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            let selectedType = $('#category_type').val();

            function toggleParentAndSortingFields(type) {
                if (type === 'Main') {
                    $('#parent_input').hide();
                    $('#sorting_field').show();
                    $('#image_field').hide();
                    $('#description_field').hide();
                } else {
                    $('#parent_input').show();
                    $('#sorting_field').hide();
                    $('#image_field').show();
                    $('#description_field').show();

                    if (type === 'Sub') {
                        $('#main-category-options').show();
                        $('#sub-category-options').hide();
                    } else if (type === 'Subsub') {
                        $('#main-category-options').hide();
                        $('#sub-category-options').show();
                    }
                }
            }

            // On page load
            toggleParentAndSortingFields(selectedType);

            // On change
            $('#category_type').on('change', function() {
                let type = $(this).val();
                toggleParentAndSortingFields(type);
            });
        });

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

            // extraPlugins:["justify"]
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/category/sub/edit.blade.php ENDPATH**/ ?>