<?php $__env->startSection('title', 'Resource Edit'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Resource Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.blog.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.blog.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id">

                             <div class="col-md-4 col-sm-6 form-group">
                                <label>Main Category</label>
                                <select name="category_id" id="main_category" class="form-control">
                                    <option value="">--Select Main Category--</option>
                                    <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>" <?php echo e($dataInfo->category_id == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>


                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title" id="blog_title"
                                    required placeholder="Type Title" value="<?php echo e($dataInfo->title); ?>">
                                <?php if($errors->has('title')): ?>
                                    <span class="error"><?php echo e($errors->first('title')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Blog Type</strong>
                                <select class="form-control custom-input" name="type" required>
                                    <option value="">-- Select A Blog Type --</option>
                                    <option value="Blog" <?php echo e($dataInfo->type === 'Blog' ? 'selected' : ''); ?>>Resources
                                    </option>
                                    <option value="Projects" <?php echo e($dataInfo->type === 'Projects' ? 'selected' : ''); ?>>Other Activities
                                    </option>

                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group mt-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="is_activity" name="is_activity" value="1" <?php echo e($dataInfo->is_activity ? 'checked' : ''); ?>>
                                    <label class="custom-control-label" for="is_activity" style="font-weight: bold;">Is Activities?</label>
                                </div>
                                <small class="text-muted">Tick if this item should show in the Activities section.</small>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" required
                                    placeholder="Type slug" value="<?php echo e($dataInfo->slug); ?>" id="slug">
                                <?php if($errors->has('slug')): ?>
                                    <span class="error"><?php echo e($errors->first('slug')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Segment</strong>
                                <input type="text" class="form-control custom-input" name="segment"
                                    placeholder="Segment" value="<?php echo e($dataInfo->segment); ?>" />
                                <?php if($errors->has('segment')): ?>
                                    <span class="error"><?php echo e($errors->first('segment')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Type Meta Title" value="<?php echo e($dataInfo->meta_title); ?>">
                                <?php if($errors->has('meta_title')): ?>
                                    <span class="error"><?php echo e($errors->first('meta_title')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Meta Keyword</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    id="meta_keywords" placeholder="Type Meta Keyword"
                                    value="<?php echo e($dataInfo->meta_keywords); ?>">
                            </div>
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Image</strong>

                                <div class="d-flex">
                                    <input type="file" name="image" class="form-control custom-input"
                                        onchange="previewImage(event)" placeholder="blog image" style="width:90%">
                                    <?php if($errors->has('image')): ?>
                                        <span class="error"><?php echo e($errors->first('image')); ?></span>
                                    <?php endif; ?>

                                    <img id="image-preview"
                                        src="<?php echo e($dataInfo->image ? asset($dataInfo->image) : asset('no-image.png')); ?>"
                                        alt="Image Preview"
                                        style="display:block; margin-left:10px; height:50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Meta Description</strong>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Target Description"><?php echo e($dataInfo->meta_description); ?></textarea>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Content</strong>
                                <textarea class=" form-control custom-input" name="content" id="Content" placeholder="Type Content">
                                    <?php $__currentLoopData = $dataInfo->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $contentInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php echo $contentInfo->details_segment; ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                               </textarea>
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
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('content', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "600px",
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
        $('#blog_title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/blog/edit.blade.php ENDPATH**/ ?>