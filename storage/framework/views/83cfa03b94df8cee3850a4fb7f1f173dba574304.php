<?php $__env->startSection('title', 'Industry Edit'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Industry Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.industries.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.industries.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="id" value="<?php echo e($dataInfo->id); ?>">

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>Main Category</label>
                                <select name="category_id" id="main_category" class="form-control">
                                    <option value="">--Select Main Category--</option>
                                    <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>" <?php echo e($dataInfo->category_id == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>


                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title" id="title" required
                                    placeholder="Type Title" value="<?php echo e($dataInfo->title); ?>"/>
                                <?php if($errors->has('title')): ?>
                                    <span class="error"><?php echo e($errors->first('title')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug" required
                                    placeholder="Type slug" value="<?php echo e($dataInfo->slug); ?>"/>
                                <?php if($errors->has('slug')): ?>
                                    <span class="error"><?php echo e($errors->first('slug')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Image</strong>
                                <div class="d-flex">
                                    <input type="file" class="form-control custom-input" name="image" id="image"
                                        accept="image/*" onchange="previewImage(event)" style="max-width: 88%" />
                                    <img id="image-preview" src="<?php echo e($dataInfo->image ? asset($dataInfo->image) : '#'); ?>" alt="Image Preview"
                                        style="display: <?php echo e($dataInfo->image ? 'block' : 'none'); ?>; margin-left: 10px; height: 50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                                </div>
                            </div>
                            
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting" id="sorting"
                                    placeholder="Sorting Order" value="<?php echo e($dataInfo->sorting); ?>"/>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Description</strong>
                                <textarea class=" form-control custom-input" name="description" id="description" placeholder="Type Description"><?php echo $dataInfo->description; ?></textarea>
                            </div>
                            
                             <div class="col-md-6 col-sm-6 form-group">
                                <strong>Status</strong>
                                <select name="status" class="form-control">
                                    <option value="Active" <?php echo e($dataInfo->status == 'Active' ? 'selected' : ''); ?>>Active</option>
                                    <option value="Inactive" <?php echo e($dataInfo->status == 'Inactive' ? 'selected' : ''); ?>>Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-12 col-sm-12 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Type Meta Title" value="<?php echo e($dataInfo->meta_title); ?>" />
                            </div>

                            <div class="col-md-12 col-sm-12 form-group">
                                <strong>Meta Description</strong>
                                <textarea class="form-control custom-input" name="meta_description" id="meta_description" placeholder="Type Meta Description" rows="3"><?php echo e($dataInfo->meta_description); ?></textarea>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <a href="<?php echo e(route('admin.industries.index')); ?>" class="btn btn-warning btn-icon mr-1">
                                    <i data-feather='refresh-ccw'></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "<?php echo e(route('admin.imageUpload', ['_token' => csrf_token()])); ?>",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "400px"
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
    </script>

    <script type="text/javascript">
        $('#title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>
    

<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/industries/edit.blade.php ENDPATH**/ ?>