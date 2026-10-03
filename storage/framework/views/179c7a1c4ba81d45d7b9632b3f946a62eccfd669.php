<?php $__env->startSection('title', $solution->meta_title ?? $solution->title); ?>
<?php $__env->startSection('description', $solution->meta_description ?? $solution->title); ?>
<?php $__env->startSection('keyword', $solution->title); ?>
<?php $__env->startSection('image', asset($solution->image)); ?>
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
                        <h1><?php echo e($solution->title); ?></h1>
                        <ul>
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li>Solutions</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Start Solution Details Section ======-->
    <section class="service-details-sec pt-80 pb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <!--==== Service Details Wrapper ===-->
                    <div class="service-details-wrapper">
                        <div class="service-item" data-aos="fade-up" data-aos-duration="1000">
                            <div class="thumbnail">
                                <img src="<?php echo e(solutionImage($solution->image)); ?>" alt="<?php echo e($solution->title); ?>">
                            </div>
                            <div class="service-content">
                                <h3 class="title"><?php echo e($solution->title); ?></h3>

                                <?php echo $solution->description; ?>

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
                            <h4 class="widget-title">All Solutions</h4>
                            <div class="widget-content">
                                <ul id="sidebar-load-more-container">
                                    <?php $__currentLoopData = $solutionsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $solutionItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="sidebar-load-more-item" <?php if($index >= 5): ?> style="display: none;" <?php endif; ?>>
                                            <a href="<?php echo e(url($solutionItem->slug)); ?>"><?php echo e($solutionItem->title); ?><i class="far fa-long-arrow-right"></i></a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                                <?php if(count($solutionsList) > 5): ?>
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
    <!--====== End Solution Details Section ======-->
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
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "<?php echo e($solution->title); ?>",
  "description": "<?php echo e($solution->meta_description ?? $solution->title); ?>",
  "image": "<?php echo e(asset($solution->image)); ?>",
  "url": "<?php echo e(url()->current()); ?>",
  "publisher": {
    "@type": "Organization",
    "name": "Regenerative Agrotech Limited"
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/solution_details.blade.php ENDPATH**/ ?>