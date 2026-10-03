<?php $__env->startSection('title', 'Site Info Update'); ?>

<?php $__env->startSection('content'); ?>
    <div class="content-body">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Site Info Update</h4>
                
            </div>
            <div class="card-body">
                <form id="ajax_form" action="<?php echo e(route('admin.siteInfo.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="row">

                        
                        <div class="col-md-6 mb-2">
                            <label><strong>Site Name</strong></label>
                            <input type="text" class="form-control" name="name" value="<?php echo e($dataInfo->name ?? ''); ?>"
                                placeholder="Enter site name">
                        </div>

                        
                        <div class="col-md-6 mb-2">
                            <label><strong>Address</strong></label>
                            <input type="text" class="form-control" name="address" value="<?php echo e($dataInfo->address ?? ''); ?>"
                                placeholder="Enter address">
                        </div>

                        
                        <div class="col-md-6 mb-2">
                            <label><strong>Phone</strong></label>
                            <input type="text" class="form-control" name="phone" value="<?php echo e($dataInfo->phone ?? ''); ?>"
                                placeholder="Enter phone number">
                        </div>

                        
                        <div class="col-md-6 mb-2">
                            <label><strong>Email</strong></label>
                            <input type="email" class="form-control" name="email" value="<?php echo e($dataInfo->email ?? ''); ?>"
                                placeholder="Enter email">
                        </div>

                        
                        <div class="col-md-6 mb-2">
                            <label><strong>WhatsApp Number</strong></label>
                            <input type="text" class="form-control" name="whatsapp_number" value="<?php echo e($dataInfo->whatsapp_number ?? ''); ?>"
                                placeholder="Enter WhatsApp number (e.g., 8801234567890)">
                            <small class="form-text text-muted">Include country code without + (e.g., 8801234567890)</small>
                        </div>

                        
                        <div class="col-md-6 mb-2">
                            <label><strong>Logo</strong></label>
                            <input type="file" class="form-control" name="logo" accept="image/*" id="logoInput"
                                onchange="previewImage('logoInput', 'logoPreview')">
                            <img id="logoPreview" src="<?php echo e($dataInfo->logo ?? '#'); ?>" class="mt-2 img-thumbnail"
                                style="max-height: 100px; <?php echo e(empty($dataInfo->logo) ? 'display:none;' : ''); ?>">
                        </div>

                        
                        <div class="col-md-6 mb-2">
                            <label><strong>Favicon</strong></label>
                            <input type="file" class="form-control" name="favicon" accept="image/*" id="faviconInput"
                                onchange="previewImage('faviconInput', 'faviconPreview')">
                            <img id="faviconPreview" src="<?php echo e($dataInfo->favicon ?? '#'); ?>" class="mt-2 img-thumbnail"
                                style="max-height: 50px; <?php echo e(empty($dataInfo->favicon) ? 'display:none;' : ''); ?>">
                        </div>

                        
                        <div class="col-md-6 mb-2">
                            <label><strong>Facebook URL</strong></label>
                            <input type="url" class="form-control" name="facebook_url"
                                value="<?php echo e($dataInfo->facebook_url ?? ''); ?>" placeholder="https://facebook.com/yourpage">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Twitter URL</strong></label>
                            <input type="url" class="form-control" name="twitter_url"
                                value="<?php echo e($dataInfo->twitter_url ?? ''); ?>" placeholder="https://twitter.com/yourprofile">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>LinkedIn URL</strong></label>
                            <input type="url" class="form-control" name="linkedin_url"
                                value="<?php echo e($dataInfo->linkedin_url ?? ''); ?>"
                                placeholder="https://linkedin.com/in/yourprofile">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Instagram URL</strong></label>
                            <input type="url" class="form-control" name="instagram_url"
                                value="<?php echo e($dataInfo->instagram_url ?? ''); ?>" placeholder="https://instagram.com/yourpage">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Pinterest URL</strong></label>
                            <input type="url" class="form-control" name="pinterest_url"
                                value="<?php echo e($dataInfo->pinterest_url ?? ''); ?>"
                                placeholder="https://pinterest.com/yourprofile">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Portfolio URL</strong></label>
                            <input type="url" class="form-control" name="portfolio_url"
                                value="<?php echo e($dataInfo->portfolio_url ?? ''); ?>"
                                placeholder="https://portfolio.com/yourprofile">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label><strong>Footer Content</strong></label>
                            <textarea class="form-control" name="footer_content" rows="4"
                                placeholder="Enter footer content"><?php echo e($dataInfo->footer_content ?? ''); ?></textarea>
                        </div>

                        
                        <div class="col-12 d-flex justify-content-end mt-1">
                            <button type="reset" class="btn btn-warning  mr-2">
                                <i data-feather="refresh-ccw"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary" id="save-btn">
                                <i data-feather="save"></i> Update
                            </button>

                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <script>
        function previewImage(inputId, previewId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = '#';
                preview.style.display = 'none';
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admins.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/admins/siteInfo/index.blade.php ENDPATH**/ ?>