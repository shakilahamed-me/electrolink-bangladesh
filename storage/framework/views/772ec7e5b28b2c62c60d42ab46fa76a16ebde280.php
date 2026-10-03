<?php $__env->startSection('title', 'Content Management'); ?>
<?php $__env->startSection('content'); ?>
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Content Management</h2>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <!-- Tab Navigation -->
                        <ul class="nav nav-tabs mb-3" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request('type', 'Who We Are') == 'Who We Are' ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('admin.aboutUs.index', ['type' => 'Who We Are'])); ?>">
                                    <i data-feather="user"></i> Who We Are
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request('type') == 'Mission' ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('admin.aboutUs.index', ['type' => 'Mission'])); ?>">
                                    <i data-feather="target"></i> Mission
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request('type') == 'Vision' ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('admin.aboutUs.index', ['type' => 'Vision'])); ?>">
                                    <i data-feather="eye"></i> Vision
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request('type') == 'Values' ? 'active' : ''); ?>" 
                                   href="<?php echo e(route('admin.aboutUs.index', ['type' => 'Values'])); ?>">
                                    <i data-feather="info"></i> Values
                                </a>
                            </li>
                        </ul>

                        <!-- Content Form -->
                        <form class="row" id="ajax_form" action="<?php echo e(route('admin.aboutUs.store')); ?>" method="POST"
                            enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" value="<?php echo e($dataInfo->id ?? ''); ?>" name="id" />
                            <input type="hidden" value="<?php echo e(request('type', 'Who We Are')); ?>" name="type" />
                            
                            <div class="col-12 mb-3">
                                <div class="alert alert-info">
                                    <i data-feather="info"></i>
                                    <strong>Currently Editing:</strong> <?php echo e(request('type', 'Who We Are')); ?> Page Content
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title"
                                    value="<?php echo e($dataInfo->title ?? ''); ?>" required placeholder="Type Page Title" />
                                <?php if($errors->has('title')): ?>
                                    <span class="error"><?php echo e($errors->first('title')); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Sub Title</strong>
                                <input type="text" class="form-control custom-input" name="sub_title"
                                    value="<?php echo e($dataInfo->sub_title ?? ''); ?>" placeholder="Type Sub Title" />
                            </div>

                            <div class="col-md-12 col-sm-12 form-group">
                                <strong>Image</strong>
                                <input type="file" class="form-control custom-input" name="image" />
                                <?php if(isset($dataInfo->image) && $dataInfo->image): ?>
                                    <div class="mt-1">
                                        <img src="<?php echo e(asset($dataInfo->image)); ?>" width="100" class="rounded shadow-sm" />
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Description</strong>
                                <textarea class="form-control custom-input" name="description" id="description"
                                    placeholder="Type Description"><?php echo e($dataInfo->description ?? ''); ?></textarea>
                            </div>

                            <?php if(request('type', 'Who We Are') == 'Who We Are'): ?>
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Type Meta Title" value="<?php echo e($dataInfo->meta_title ?? ''); ?>"/>
                                <?php if($errors->has('meta_title')): ?>
                                    <span class="error"><?php echo e($errors->first('meta_title')); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Meta Keyword</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    id="meta_keywords" placeholder="Type Meta Keyword" value="<?php echo e($dataInfo->meta_keywords ?? ''); ?> "/>
                            </div>
                            
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Meta Description</strong>
                                <textarea class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Target Description"><?php echo e($dataInfo->meta_description ?? ''); ?></textarea>
                            </div>
                            <?php endif; ?>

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
        </div> <!-- end row -->
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "asasd",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "600px",
            toolbar: [
                { name: 'document', items: ['Preview'] },
                { name: 'clipboard', items: ['Cut','Copy','Paste','PasteText','PasteFromWord','-','Undo','Redo'] },
                { name: 'editing', items: ['Find','Replace','-','SelectAll','-','Scayt'] },
                { name: 'insert', items: ['Image','Table','HorizontalRule','Smiley','SpecialChar','PageBreak'] },
                '/',
                { name: 'styles', items: ['Styles','Format'] },
                { name: 'basicstyles', items: ['Bold','Italic','Strike','-','RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList','BulletedList','-','Outdent','Indent','-','Blockquote','list', 'blocks', 'align', 'bidi', 'paragraph', 'justify','left','right'] },
                { name: 'links', items: ['Link','Unlink','Anchor'] },
                { name: 'tools', items: ['Maximize','-','About'] },
            ],
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/aboutUs/index.blade.php ENDPATH**/ ?>