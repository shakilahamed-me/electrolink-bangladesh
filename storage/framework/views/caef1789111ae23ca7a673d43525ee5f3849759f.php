<?php $__env->startSection('title', 'Services | Regenerative Agrotech Limited'); ?>
<?php $__env->startSection('description', 'Explore the key services of our regenerative agro project, including crop farming, livestock
    development, renewable energy, and sustainable agriculture.'); ?>
<?php $__env->startSection('keyword', 'regenerative agriculture, services, sustainable farming, livestock development, renewable
    energy'); ?>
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
                            <h1><?php echo e($banner->title ?? 'Our Services'); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li><?php echo e($banner->title ?? 'Our Services'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--====== End Page Banner ======-->
        <section class="agricko-service-sec pt-80 pb-100">
            <div class="container">
                <div class="row justify-content-center">
                    <?php $__currentLoopData = $servicesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Service Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="<?php echo e(route('services.details', $service->slug)); ?>">
                                             <img src="<?php echo e($service->image ? asset($service->image) : asset('frontend/images/no-image.jpg')); ?>" alt="<?php echo e($service->title); ?>">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h4 class="card-title">
                                            <a href="<?php echo e(route('services.details', $service->slug)); ?>">
                                                <?php echo e($service->title); ?>

                                            </a>
                                        </h4>
                                        <a href="<?php echo e(route('services.details', $service->slug)); ?>" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>
            </div>
        </section>

    </main>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Services",
  "description": "Key services of our regenerative and sustainable agro project, including crop farming, livestock development, renewable energy, and community support.",
  "url": "<?php echo e(url()->current()); ?>",
  "publisher": {
    "@type": "Organization",
    "name": "<?php echo e(config('app.name')); ?>",
    "url": "<?php echo e(url('/')); ?>"
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/services.blade.php ENDPATH**/ ?>