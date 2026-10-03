<?php $__env->startSection('title', $industry->meta_title ?? $industry->title); ?>
<?php $__env->startSection('description', $industry->meta_description ?? $industry->title); ?>
<?php $__env->startSection('keyword', $industry->title); ?>
<?php $__env->startSection('image', asset($industry->image)); ?>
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
                        <h1><?php echo e($industry->title); ?></h1>
                        <ul>
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li>Industries</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Start Industry Details Section ======-->
    <section class="service-details-sec pt-80 pb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <!--==== Service Details Wrapper ===-->
                    <div class="service-details-wrapper">
                        <div class="service-item" data-aos="fade-up" data-aos-duration="1000">
                            <div class="thumbnail">
                                <img src="<?php echo e(industryImage($industry->image)); ?>" alt="<?php echo e($industry->title); ?>">
                            </div>
                            <div class="service-content">
                                <h3 class="title"><?php echo e($industry->title); ?></h3>

                                <?php echo $industry->description; ?>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-10">
                    <!--===  Sidebar Widget Area  ===-->
                    <div class="sidebar-widget-area">
                        <!--===  Sidebar Widget  ===-->
                        <div class="sidebar-widget sidebar-categories-widget mb-30" data-aos="fade-up"
                            data-aos-duration="800">
                            <h4 class="widget-title">All Industries</h4>
                            <div class="widget-content">
                                <ul id="sidebar-load-more-container">
                                    <?php $__currentLoopData = $industriesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $industryItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="sidebar-load-more-item" <?php if($index >= 5): ?> style="display: none;" <?php endif; ?>>
                                            <a href="<?php echo e(url($industryItem->slug)); ?>"><?php echo e($industryItem->title); ?><i class="far fa-long-arrow-right"></i></a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                                <?php if(count($industriesList) > 5): ?>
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
    </section>
    <!--====== End Industry Details Section ======-->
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
                    item.style.display = 'list-item'; 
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
    "@type": "Article",
    "headline": "<?php echo e($industry->title); ?>",
    "description": "<?php echo e($industry->meta_description ?? $industry->title); ?>",
    "image": "<?php echo e(asset($industry->image)); ?>",
    "url": "<?php echo e(url()->current()); ?>",
    "datePublished": "<?php echo e($industry->created_at); ?>",
    "publisher": {
        "@type": "Organization",
        "name": "Regenerative Agrotech Limited"
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/industry_details.blade.php ENDPATH**/ ?>