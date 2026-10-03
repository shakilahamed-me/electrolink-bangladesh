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
                            <h1>Resources</h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">
                                        Home </a>
                                </li>
                                <li>
                                    <?php echo e($blogInfo->title); ?> </li>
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
                                <ul class="recent-post-list" id="sidebar-load-more-container">
                                    <?php $__currentLoopData = $resourceList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $resource): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="post-thumbnail-content sidebar-load-more-item" <?php if($index >= 5): ?> style="display: none;" <?php endif; ?>>
                                        <img src="<?php echo e(asset($resource->image)); ?>" alt="post thumb">
                                        <div class="post-title-date">
                                            <h6><a href="<?php echo e(url($resource->slug)); ?>"><?php echo e($resource->title); ?></a></h6>
                                        </div>
                                    </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                                <?php if(count($resourceList) > 5): ?>
                                    <div class="text-center mt-20 sidebar-load-more-container">
                                        <button id="sidebar-load-more-btn" class="modern-load-more-btn" style="padding: 8px 20px; font-size: 14px;">
                                            Load More <i class="fas fa-arrow-down"></i>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            </div>
        </section><!--====== End Blog Details Section ======-->
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Load More Logic for Sidebar
        const sidebarLoadMoreBtn = document.getElementById('sidebar-load-more-btn');
        if(sidebarLoadMoreBtn) {
            sidebarLoadMoreBtn.addEventListener('click', function() {
                const hiddenItems = document.querySelectorAll('.sidebar-load-more-item[style*="display: none"]');
                hiddenItems.forEach(item => {
                    // Using flex because the original class .post-thumbnail-content might be flex, but block/list-item works as well.
                    item.style.display = 'flex'; 
                });
                this.parentElement.style.display = 'none'; // Hide the load more button row
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>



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

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/resource_details.blade.php ENDPATH**/ ?>