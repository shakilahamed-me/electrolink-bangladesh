<?php $__env->startSection('title', $service->meta_title ?? $service->title); ?>
<?php $__env->startSection('description', $service->meta_description ??
    Str::limit(strip_tags(optional($service->contents->first())->details_segment), 160)); ?>
<?php $__env->startSection('keyword', $service->meta_keywords ?? 'regenerative agriculture, sustainable farming, agro services'); ?>
<?php $__env->startSection('image', asset($service->image ?? imageNotFound())); ?>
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
                            <h1>Our Services</h1>
                            <ul>
                                <li>
                                    <a href="<?php echo e(route('home')); ?>">
                                        Home </a>
                                </li>
                                <li>
                                    <?php echo e($service->title); ?> </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--====== End Page Banner ======-->
        <!--====== Start Service Details Section ======-->
        <section class="service-details-sec pt-80 pb-100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-10">
                        <!--==== Service Details Wrapper ===-->
                        <div class="service-details-wrapper">
                            <div class="service-item" data-aos="fade-up" data-aos-duration="1000">
                                <div class="thumbnail">
                                    <img src="<?php echo e(asset($service->image)); ?>" alt="<?php echo e($service->title); ?>">
                                </div>
                                <div class="service-content">
                                    <h3 class="title"><?php echo e($service->title); ?></h3>

                                    <?php $__currentLoopData = $service->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $descriptionInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php echo $descriptionInfo->details_segment; ?>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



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
                                <h4 class="widget-title">All Services</h4>
                                <div class="widget-content">
                                    <ul>
                                        <?php $__currentLoopData = $servicesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $serviceItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><a href="<?php echo e(route('services.details', $serviceItem->slug)); ?>"><?php echo e($serviceItem->title); ?><i
                                                        class="far fa-long-arrow-right"></i></a></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section><!--====== End Service Details Section ======-->

    </main>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "<?php echo e($service->title); ?>",
  "description": "<?php echo e(strip_tags($service->meta_description ?? optional($service->contents->first())->details_segment)); ?>",
  "image": "<?php echo e(asset($service->image)); ?>",
  "url": "<?php echo e(url()->current()); ?>",
  "provider": {
    "@type": "Organization",
    "name": "<?php echo e(config('app.name')); ?>",
    "url": "<?php echo e(url('/')); ?>"
  }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('website.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/uniqtahg/public_html/resources/views/website/pages/service_details_new.blade.php ENDPATH**/ ?>