<?php $__env->startSection('title', 'Our Activities | Regenerative Agro Operations'); ?>
<?php $__env->startSection('description', 'Explore our ongoing agricultural activities including crop cultivation, livestock management,
    fodder production, and sustainable farming practices.'); ?>
<?php $__env->startSection('keyword', 'agro activities, regenerative farming activities, livestock farming, fodder production, sustainable
    agriculture'); ?>
<?php $__env->startSection('image', imageNotFound()); ?>
<?php $__env->startSection('url', url()->current()); ?>
<?php $__env->startSection('canonical', url()->current()); ?>

<?php $__env->startSection('content'); ?>

    <main><!--====== Start Page Banner ======-->
          <section class="page-banner bg_cover"
            style="background-image: url(<?php echo e($banner && $banner->banner ? asset($banner->banner) : asset('frontend/images/innerpage/bg/page-banner.jpg')); ?>);">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1><?php echo e($banner->title ?? 'Activities'); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li><?php echo e($banner->title ?? 'Activities'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--====== End Page Banner ======-->
        <!--====== Start Blog Section ======-->
        <section class="blog-grid-sec pt-130 pb-190">
            <div class="container">
                <div class="row">
                    <?php $__currentLoopData = $activitesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Post Item ===-->
                            <div class="agricko-post-item mb-40" data-aos="fade-up"
                                data-aos-duration="<?php echo e(1000 + $loop->index * 200); ?>">
                                <div class="post-thumbnail">
                                    <img src="<?php echo e(asset($activity->image)); ?>" alt="blog image">

                                </div>
                                <div class="post-content">

                                    <h4><a
                                            href="<?php echo e(url($activity->slug)); ?>"><?php echo e($activity->title); ?></a>
                                    </h4>
                                    <a href="<?php echo e(url($activity->slug)); ?>"
                                        class="read-more style-one">Learn More</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                </div>
            </div>
        </section><!--====== End Blog Section ======-->

    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Our Activities",
  "description": "Our ongoing agricultural activities including crop cultivation, livestock management, fodder production, and regenerative farming practices.",
  "url": "<?php echo e(url()->current()); ?>",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Regenerative Agrotech Limited",
    "url": "<?php echo e(url('/')); ?>"
  },
  "mainEntity": {
    "@type": "ItemList",
    "itemListOrder": "https://schema.org/ItemListOrderAscending",
    "numberOfItems": <?php echo e($activitesList->count()); ?>,
    "itemListElement": [
      <?php $__currentLoopData = $activitesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      {
        "@type": "ListItem",
        "position": <?php echo e($index + 1); ?>,
        "url": "<?php echo e(url($activity->slug)); ?>",
        "name": "<?php echo e($activity->title); ?>"
      }<?php if(!$loop->last): ?>,<?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    ]
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Downloads\app\resources\views/website/pages/blog.blade.php ENDPATH**/ ?>