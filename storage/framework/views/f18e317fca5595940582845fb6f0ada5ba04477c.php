<?php $__env->startSection('title', 'Home FAQ Edit'); ?>
<?php $__env->startSection('content'); ?>

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Home FAQ Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="<?php echo e(route('admin.homeFaq.index')); ?>"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.homeFaq.update')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id); ?>" name="id">

                            <div class="col-md-12 form-group">
                                <strong>Question</strong>
                                <textarea class="form-control custom-input" id="question" name="question" rows="2" required
                                    placeholder="Question"><?php echo e($dataInfo->question); ?></textarea>
                                <?php if($errors->has('question')): ?>
                                    <span class="error"><?php echo e($errors->first('question')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-12 form-group">
                                <strong>Answer</strong>
                                <textarea class="form-control custom-input" id="answer" name="answer" rows="4" required placeholder="Answer"><?php echo e($dataInfo->answer); ?></textarea>
                                <?php if($errors->has('answer')): ?>
                                    <span class="error"><?php echo e($errors->first('answer')); ?></span>
                                <?php endif; ?>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $('#question').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });
        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }

        $(document).ready(function() {
            // Determine IDs
            let mainCategoryId = '<?php echo e($mainCategoryId ?? ''); ?>';
            let dataCategoryId = '<?php echo e($dataInfo->category_id ?? ''); ?>';
            let dataSubCategoryId = '<?php echo e($dataInfo->sub_category_id ?? ''); ?>'; // This stores Child ID

            // If mainCategoryId != dataCategoryId, then dataCategoryId IS the Sub ID.
            // If mainCategoryId == dataCategoryId, then Sub ID is null (Main only selected).
            let currentSubId = (mainCategoryId != dataCategoryId) ? dataCategoryId : '';
            let currentChildId = dataSubCategoryId;

            // Load Main Categories function
            function loadMainCategories(module, selectedId = null) {
                 $('#main_category_id').empty().append('<option value="">--Select Main Category--</option>');
                 $('#category_id').empty().append('<option value="">--Select Sub Category--</option>');
                 $('#sub_category_id').empty().append('<option value="">--Select Child Category--</option>');

                 if(module) {
                      $.ajax({
                        url: "<?php echo e(route('admin.category.getMainCategoriesByModule')); ?>",
                        type: "GET",
                        data: { module: module },
                        success: function(response) {
                            $.each(response, function(key, value) {
                                let isSelected = (value.id == selectedId) ? 'selected' : '';
                                $('#main_category_id').append('<option value="' + value.id + '" ' + isSelected + '>' + value.name + '</option>');
                            });
                        }
                    });
                 }
            }

            // Load Sub Categories function
            function loadSubCategories(parentId, selectedId = null) {
                $('#category_id').empty().append('<option value="">--Select Sub Category--</option>');
                
                if (parentId) {
                    $.ajax({
                        url: "<?php echo e(route('admin.category.getSubCategories')); ?>",
                        type: "GET",
                        data: { parent_id: parentId },
                        success: function(response) {
                            $.each(response, function(key, value) {
                                let isSelected = (value.id == selectedId) ? 'selected' : '';
                                $('#category_id').append('<option value="' + value.id + '" ' + isSelected + '>' + value.name + '</option>');
                            });
                        }
                    });
                }
            }

            // Load Child Categories function
            function loadChildCategories(parentId, selectedId = null) {
                $('#sub_category_id').empty().append('<option value="">--Select Child Category--</option>');

                if (parentId) {
                     $.ajax({
                        url: "<?php echo e(route('admin.category.getChildCategories')); ?>",
                        type: "GET",
                        data: { parent_id: parentId },
                        success: function(response) {
                             $.each(response, function(key, value) {
                                let isSelected = (value.id == selectedId) ? 'selected' : '';
                                $('#sub_category_id').append('<option value="' + value.id + '" ' + isSelected + '>' + value.name + '</option>');
                            });
                        }
                    });
                }
            }

            // Initial Load
            if (mainCategoryId) {
                loadSubCategories(mainCategoryId, currentSubId);
            }
            if (currentSubId) {
                loadChildCategories(currentSubId, currentChildId);
            }

            // Event Listeners
            $('#type').change(function() {
                let module = $(this).val();
                loadMainCategories(module);
            });

            $('#main_category_id').change(function() {
                let id = $(this).val();
                loadSubCategories(id);
                $('#sub_category_id').empty().append('<option value="">--Select Child Category--</option>');
            });

            $('#category_id').change(function() {
                let id = $(this).val();
                loadChildCategories(id);
            });
        });
    </script>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/home_faq/edit.blade.php ENDPATH**/ ?>