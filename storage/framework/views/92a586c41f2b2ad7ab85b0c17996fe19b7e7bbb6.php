<?php $__env->startSection('title', $blogInfo->title); ?>
<?php $__env->startSection('description', $blogInfo->meta_description); ?>
<?php $__env->startSection('keyword', $blogInfo->meta_keywords); ?>
<?php $__env->startSection('image', asset($blogInfo->image)); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>

    <main><!--====== Start Page Banner ======-->
        <section class="page-banner bg_cover"
            style="background-image: url(<?php echo e(asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <!-- Page Content -->
                        <div class="page-content text-center">
                            <h1><?php echo e($blogInfo->title); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">
                                        Home </a>
                                </li>
                                <li>
                                     Resources</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->
        <!--====== Start Blog Details Section ======-->
        <section class="blog-details-sec pt-50 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Blog Details Wrapper -->
                        <div class="blog-details-wrapper">
                            <!--=== Blog Post Main ===-->
                            <div class="blog-post-main mb-70">
                                <div class="blog-post-item">
                                    <div class="post-thumbnail">
                                        <img src="<?php echo e(asset($blogInfo->image)); ?>" alt="Post Thumbnail">
                                    </div>
                                    <div class="post-content" data-aos="fade-up" data-aos-duration="800">

                                        <h3 class="title"><?php echo e($blogInfo->title); ?></h3>
                                        <?php $__currentLoopData = $blogInfo->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php echo $content->details_segment; ?>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </div>
                                </div>

                            </div>
                            <!--=== Comments ===-->
                        </div>
                    </div>
                    <div class="col-lg-4">

                        <!--=== Sidebar Widget ===-->
                        <div class="sidebar-widget sidebar-post-widget mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <h4 class="widget-title">Recent Resources</h4>
                            <div class="widget-content">
                                <ul class="recent-post-list">
                                    <?php $__currentLoopData = $activitesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="post-thumbnail-content">
                                        <img src="<?php echo e(asset($activity->image)); ?>" alt="post thumb">
                                        <div class="post-title-date">
                                            <h6><a href="<?php echo e(url($activity->slug)); ?>"><?php echo e($activity->title); ?></a></h6>
                                        </div>
                                    </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            </div>
        </section><!--====== End Blog Details Section ======-->
    </main>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "BlogPosting",
    "headline": "<?php echo e($blogInfo->title); ?>",
    "description": "<?php echo e($blogInfo->meta_description); ?>",
    "image": "<?php echo e(asset($blogInfo->image)); ?>",
    "url": "<?php echo e(url()->current()); ?>",
    "datePublished": "<?php echo e($blogInfo->created_at); ?>",
    "publisher": {
        "@type": "Organization",
        "name": "<?php echo e($siteInfo->name ?? 'Kyoritsu Bangladesh'); ?>",
        "logo": {
            "@type": "ImageObject",
            "url": "<?php echo e($siteInfo->logo ?? ''); ?>"
        }
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/blog_details.blade.php ENDPATH**/ ?>