<?php $__env->startSection('title', $categoryInfo->meta_title); ?>
<?php $__env->startSection('description', $categoryInfo->meta_description); ?>
<?php $__env->startSection('keyword', $categoryInfo->meta_keywords); ?>
<?php $__env->startSection('image', $categoryInfo->image); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>




<?php $__env->startSection('content'); ?>
    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;"> <?php echo e($categoryInfo->name); ?></h1>
                <h6 style="color:#ffffff;"> <?php echo e($categoryInfo->tagline); ?></h4>
            </div>
        </div>
    </div>
    <section class="categories-page">
        <div class="container">
            <div class="all-categories mt-4">
                <div class="row g-1">
                    <?php $__currentLoopData = $categoryInfo->childs ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $childCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-6 col-lg-2 col-sm-4">
                            <div class="common_category_widget text-center">
                                <a href="<?php echo e(route('subCategory', ['category' => $categoryInfo->slug, 'slug' => $childCategory->slug])); ?>"
                                    class="d-block w-100">
                                    <div class="icon">
                                        <img src="<?php echo e($childCategory->image); ?>" alt="<?php echo e($childCategory->name); ?>"
                                            width="60" onerror="this.onerror=null;this.src='<?php echo e(imageNotFound()); ?>';">
                                    </div>
                                    <div class="title">
                                        <h4><?php echo e($childCategory->name); ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="description-area my-4">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="common_title text-center">Description</h4>
                        <p><?php echo $categoryInfo->description; ?></p>
                    </div>
                </div>
            </div>

            <div id="brand-section">

            </div>


        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>
    <script>
        $(document).ready(function() {
            $("#brand_title").text("Featured Brands");
            setTimeout(() => {
                loadBrandSection();
            }, 200);
        });

        function loadBrandSection() {
            $.ajax({
                url: "<?php echo e(route('ajax.brand.section')); ?>",
                type: 'GET',
                data: {
                    limit: 6
                },
                success: function(view) {
                    $("#brand-section").html(view);
                },
                error: function(err) {
                    console.log('Error:', err);
                }
            });
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/categories.blade.php ENDPATH**/ ?>