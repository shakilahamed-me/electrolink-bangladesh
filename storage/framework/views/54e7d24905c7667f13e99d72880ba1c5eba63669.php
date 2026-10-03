<?php $__env->startSection('title', 'FAQ Create'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">FAQ Create</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="<?php echo e(route('admin.faq.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.faq.store')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>Type</label>
                                <select name="type" id="type" class="form-control">
                                    <option value="">--Select Type--</option>
                                    <option value="Product">Product</option>
                                    <option value="Industry">Industry</option>
                                    <option value="Solution">Solution</option>
                                    <option value="Resource">Resource</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>Main Category</label>
                                <select name="main_category_id" id="main_category_id" class="form-control">
                                    <option value="">--Select Main Category--</option>
                                    
                                </select>
                            </div>

                             <div class="col-md-4 col-sm-6 form-group" id="sub_category_wrapper" style="display:none;">
                                <label>Sub Category</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="">--Select Sub Category--</option>
                                    
                                </select>
                            </div>

                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                            <script>
                                $(document).ready(function() {
                                    // Type -> Main
                                    $('#type').change(function() {
                                        let module = $(this).val();
                                        $('#main_category_id').empty().append('<option value="">--Select Main Category--</option>');
                                        $('#category_id').empty().append('<option value="">--Select Sub Category--</option>');

                                        if (module === 'Product') {
                                            $('#sub_category_wrapper').show();
                                        } else {
                                            $('#sub_category_wrapper').hide();
                                        }

                                        if (module) {
                                            $.ajax({
                                                url: "<?php echo e(route('admin.category.getMainCategoriesByModule')); ?>",
                                                type: "GET",
                                                data: { module: module },
                                                success: function(response) {
                                                    $.each(response, function(key, value) {
                                                        $('#main_category_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                                                    });
                                                }
                                            });
                                        }
                                    });

                                    // Main -> Sub
                                    $('#main_category_id').change(function() {
                                        let mainCatId = $(this).val();
                                        $('#category_id').empty().append('<option value="">--Select Sub Category--</option>');

                                        if (mainCatId) {
                                            $.ajax({
                                                url: "<?php echo e(route('admin.category.getSubCategories')); ?>",
                                                type: "GET",
                                                data: { parent_id: mainCatId },
                                                success: function(response) {
                                                    $.each(response, function(key, value) {
                                                        $('#category_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                                                    });
                                                }
                                            });
                                        }
                                    });
                                });
                            </script>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Question</strong>
                                <textarea class="form-control custom-input" id="question" name="question" rows="3" required
                                    placeholder="Question"></textarea>
                                <?php if($errors->has('question')): ?>
                                    <span class="error"><?php echo e($errors->first('question')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Answer</strong>
                                <textarea class="form-control custom-input" id="answer" name="answer" rows="4" required placeholder="Answer"></textarea>
                                <?php if($errors->has('answer')): ?>
                                    <span class="error"><?php echo e($errors->first('answer')); ?></span>
                                <?php endif; ?>
                            </div>


                            <div class="col-md-6 col-sm-6 form-group d-none">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" id="slug" name="slug"
                                    placeholder="Slug" required />
                                <?php if($errors->has('slug')): ?>
                                    <span class="error"><?php echo e($errors->first('slug')); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 col-sm-6 form-group d-none">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title"
                                    placeholder="Meta Title" />
                            </div>
                            <div class="col-md-6 col-sm-6 form-group d-none">
                                <strong>Meta Keywords</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    placeholder="Meta Keywords" />
                            </div>
                            <div class="col-md-6 col-sm-6 form-group d-none">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting"
                                    placeholder="sorting" />
                            </div>

                            <div class="col-md-12 form-group d-none">
                                <strong>Meta Description</strong>
                                <textarea name="meta_description" class="form-control custom-input" rows="3" placeholder="Meta Description"></textarea>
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
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
    <script type="text/javascript">
        $('#question').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/faq/create.blade.php ENDPATH**/ ?>