<?php $__env->startSection('title', 'Our Focus Areas | Regenerative Agrotech Limited'); ?>
<?php $__env->startSection('description', 'Explore the key focus areas of our regenerative agro project, including crop farming, livestock
    development, renewable energy, and sustainable agriculture.'); ?>
<?php $__env->startSection('keyword', 'regenerative agriculture, focus areas, sustainable farming, livestock development, renewable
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
                            <h1><?php echo e($banner->title ?? 'Our Focus'); ?></h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">Home</a>
                                </li>
                                <li><?php echo e($banner->title ?? 'Our Focus'); ?></li>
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
                    <?php $__currentLoopData = $focuslist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $focus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Service Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <div class="thumbnail">
                                    <img src="<?php echo e(asset($focus->image)); ?>" alt="service image">
                                    <div class="hover-overlay"></div>
                                    <div class="hover-content-wrap">
                                        <div class="content">
                                            <h4><a
                                                    href="<?php echo e(route('ourFocusDetails', $focus->slug)); ?>"><?php echo e($focus->title); ?></a>
                                            </h4>
                                        </div>
                                        <div class="icon-button">
                                            <a href="<?php echo e(route('ourFocusDetails', $focus->slug)); ?>" class="icon-btn"><i
                                                    class="far fa-arrow-right"></i></a>
                                        </div>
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
  "name": "Our Focus Areas",
  "description": "Key focus areas of our regenerative and sustainable agro project, including crop farming, livestock development, renewable energy, and community support.",
  "url": "<?php echo e(url()->current()); ?>",
  "publisher": {
    "@type": "Organization",
    "name": "<?php echo e(config('app.name')); ?>",
    "url": "<?php echo e(url('/')); ?>"
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/our_focus.blade.php ENDPATH**/ ?>