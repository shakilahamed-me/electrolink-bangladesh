<?php $__env->startSection('title', $blogInfo->title); ?>
<?php $__env->startSection('description', $blogInfo->meta_description); ?>
<?php $__env->startSection('keyword', $blogInfo->meta_keywords); ?>
<?php $__env->startSection('image', $blogInfo->image); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>


<main>
    <!--====== Start Page Banner ======-->
    <section class="page-banner bg_cover"
        style="background-image: url(<?php echo e(asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1><?php echo e($blogInfo->title); ?></h1>
                        <ul>
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li><?php echo e($blogInfo->title); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Start Project Details Section ======-->
    <section class="project-details-sec pb-100 pt-60">
        <div class="container">
            <div class="project-details-wrapper">
                <div class="project-item">
                    <div class="content" data-aos="fade-up" data-aos-duration="1200">
                        <h4 class="title"><?php echo e($blogInfo->title); ?></h4>
                        <?php $__currentLoopData = $blogInfo->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $descriptionInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $descriptionInfo->details_segment; ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Project Details Section ======-->

</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/content_page.blade.php ENDPATH**/ ?>