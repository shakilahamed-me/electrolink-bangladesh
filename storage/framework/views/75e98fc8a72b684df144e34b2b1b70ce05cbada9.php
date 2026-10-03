<?php $__env->startSection('title', 'Manage Our Business Content'); ?>

<?php $__env->startSection('content'); ?>
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-start mb-0">Our Business Management</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active">Our Business</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h4 class="card-title">Edit Business Page Sections</h4>
                        </div>
                        <div class="card-body pt-2">
                            <!-- Tab Navigation -->
                            <ul class="nav nav-tabs mb-3" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request('type', 'Our Business') == 'Our Business' ? 'active' : ''); ?>" 
                                       href="<?php echo e(route('admin.ourBusiness.index', ['type' => 'Our Business'])); ?>">
                                        <i data-feather="briefcase"></i> Main Business Page
                                    </a>
                                </li>
                                <?php for($i=1; $i<=4; $i++): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request('type') == 'Pillar '.$i ? 'active' : ''); ?>" 
                                       href="<?php echo e(route('admin.ourBusiness.index', ['type' => 'Pillar '.$i])); ?>">
                                        <i data-feather="layers"></i> Pillar <?php echo e($i); ?>

                                    </a>
                                </li>
                                <?php endfor; ?>
                            </ul>

                            <form id="ourBusinessForm" method="POST" action="<?php echo e(route('admin.ourBusiness.store')); ?>" 
                                  enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" value="<?php echo e($dataInfo->id ?? ''); ?>" name="id" />
                                <input type="hidden" value="<?php echo e(request('type', 'Our Business')); ?>" name="type" />
                                
                                <div class="col-12 mb-3">
                                    <div class="alert alert-info">
                                        <i data-feather="info"></i>
                                        <strong>Currently Editing:</strong> <?php echo e(request('type', 'Our Business')); ?> context
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 col-sm-12 form-group mb-2">
                                        <strong>Title</strong>
                                        <input type="text" class="form-control" name="title"
                                            value="<?php echo e($dataInfo->title ?? ''); ?>" required placeholder="Type Section Title" />
                                    </div>

                                    <div class="col-md-6 col-sm-12 form-group mb-2">
                                        <strong>Sub Title (Optional)</strong>
                                        <input type="text" class="form-control" name="sub_title"
                                            value="<?php echo e($dataInfo->sub_title ?? ''); ?>" placeholder="Type Sub Title" />
                                    </div>

                                    <div class="col-md-12 col-sm-12 form-group mb-2">
                                        <strong>Image</strong>
                                        <input type="file" class="form-control" name="image" />
                                        <?php if(isset($dataInfo->image) && $dataInfo->image): ?>
                                            <div class="mt-1">
                                                <img src="<?php echo e(asset($dataInfo->image)); ?>" width="150" class="rounded shadow-sm" />
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-12 col-sm-12 form-group mb-2">
                                        <strong>Description / Content</strong>
                                        <textarea class="form-control editor" name="description" rows="10"><?php echo e($dataInfo->description ?? ''); ?></textarea>
                                    </div>

                                    <?php if(request('type', 'Our Business') == 'Our Business'): ?>
                                    <hr class="my-2" />
                                    <h4 class="mb-1">SEO Metadata</h4>

                                    <div class="col-md-6 col-sm-12 form-group mb-2">
                                        <strong>Meta Title</strong>
                                        <input type="text" class="form-control" name="meta_title"
                                            value="<?php echo e($dataInfo->meta_title ?? ''); ?>" />
                                    </div>

                                    <div class="col-md-6 col-sm-12 form-group mb-2">
                                        <strong>Meta Keywords</strong>
                                        <input type="text" class="form-control" name="meta_keywords"
                                            value="<?php echo e($dataInfo->meta_keywords ?? ''); ?>" />
                                    </div>

                                    <div class="col-md-12 col-sm-12 form-group mb-3">
                                        <strong>Meta Description</strong>
                                        <textarea class="form-control" name="meta_description" rows="3"><?php echo e($dataInfo->meta_description ?? ''); ?></textarea>
                                    </div>
                                    <?php endif; ?>

                                    <div class="col-12 text-center mt-2">
                                        <button type="submit" class="btn btn-primary me-1">Save Changes</button>
                                        <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script>
        $(document).ready(function() {
            if ($(".editor").length > 0) {
                $('.editor').each(function() {
                    CKEDITOR.replace($(this).attr('name'));
                });
            }

            $("#ourBusinessForm").on("submit", function(e) {
                e.preventDefault();
                for (instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }

                let formData = new FormData(this);
                let url = $(this).attr("action");

                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.status === 'success') {
                            toastr.success(res.message);
                            if (res.url) {
                                setTimeout(() => window.location.href = res.url, 1000);
                            }
                        } else {
                            toastr.warning(res.message);
                        }
                    },
                    error: function(err) {
                        toastr.error("Something went wrong!");
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/ourBusiness/index.blade.php ENDPATH**/ ?>